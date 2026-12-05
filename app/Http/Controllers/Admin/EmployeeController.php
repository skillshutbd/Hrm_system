<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\IssuesEmployeeCredentials;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeUser;
use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\TL;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // generateEmployeeId(), generatePassword(), issueCredentials(), resendCredentials()
    use IssuesEmployeeCredentials;

    /* =====================================================
     |  সহায়ক মেথড
     ===================================================== */

    private function isHr(): bool
    {
        return auth('Hr')->check();
    }

    private function getView(string $view): string
    {
        return ($this->isHr() ? 'hr.' : 'admin.') . $view;
    }

   private function getRoute(string $route): string
{
    return ($this->isHr() ? 'hr_admin.' : 'admin.') . $route;
}

    /** TL মডিউল বন্ধ থাকলে সব TL-সংক্রান্ত কাজ আটকে দেয় */
    private function ensureTlEnabled(): void
    {
        abort_unless(Setting::tlEnabled(), 403, 'The Team Lead module is turned off.');
    }

    /** শুধু Super Admin (guard: web) */
    private function requireSuperAdmin(): void
    {
        abort_unless(auth('web')->check(), 403);
    }

    /** অনুরোধে ডিপার্টমেন্ট না থাকলে কর্মীর নিজের ডিপার্টমেন্ট */
    private function resolveDepartmentIds(Request $request, Employee $employee): array
    {
        $ids = array_filter((array) $request->input('department_ids', []));

        return $ids
            ? Department::whereIn('id', $ids)->pluck('id')->all()
            : array_filter([$employee->department_id]);
    }

    /** Inactive employee-er upor kono kaj (TL, leave approve...) kora jabe na */
    private function inactiveError(Employee $employee)
    {
        return $employee->isInactive()
            ? back()->with('error', $employee->name . ' is inactive. Inactive employees cannot be changed or used in any action.')
            : null;
    }

    /**
     * Employee inactive hole: TL role/record, hod_id ar pending TL request shoriye dewa.
     * Employee-er nijer data (profile, leave history) thake, kintu kothao kaj kore na.
     * Login block ar chalu session kick out: EnsureEmployeeIsActive middleware.
     */
    private function handleDeactivation(Employee $employee): void
    {
        TL::where('employee_id', $employee->id)->delete();
        Department::where('hod_id', $employee->id)->update(['hod_id' => null]);

        Notification::where('employee_id', $employee->id)
            ->where('type', 'tl_assignment_request')
            ->where('status', 'pending')
            ->delete();

        if ($employee->role === 'team_lead') {
            $employee->update(['role' => 'employee']);
        }
    }

    /* =====================================================
     |  নতুন তথ্য: Employment / Probation / Confirmation / Bank / Education
     ===================================================== */

    /**
     * Notun field gulor validation rules (store + update dujayga-tei same).
     * after_or_equal:hire_date shudhu tokhon jokhon hire_date pathano hoyeche.
     */
    private function hrDetailRules(Request $request): array
    {
        $afterHire = $request->filled('hire_date') ? '|after_or_equal:hire_date' : '';

        return [
            // Employment status
            'employment_status'          => 'nullable|in:permanent,probation,internship,trainee',

            // Probation (manual) + Confirmation (auto / manual)
            'probation_end_date'         => 'nullable|required_if:employment_status,probation|date' . $afterHire,
            'confirmation_mode'          => 'nullable|in:auto,manual',
            'confirmation_duration'      => 'nullable|required_if:confirmation_mode,auto|integer|min:1|max:60',
            'confirmation_duration_unit' => 'nullable|required_if:confirmation_mode,auto|in:days,months',
            'confirmation_date'          => 'nullable|required_if:confirmation_mode,manual|date' . $afterHire,

            // Bank details
            'bank_name'                  => 'nullable|string|max:120',
            'bank_branch'                => 'nullable|string|max:120',
            'bank_account_name'          => 'nullable|string|max:120',
            'bank_account_number'        => 'nullable|string|max:40',
            'bank_routing_number'        => 'nullable|string|max:20',

            // Education (repeatable rows)
            'education'                  => 'nullable|array|max:10',
            'education.*.level'          => 'nullable|in:ssc,hsc,diploma,bachelor,master,phd,other',
            'education.*.degree'         => 'nullable|string|max:150',
            'education.*.institution'    => 'nullable|string|max:150',
            'education.*.major'          => 'nullable|string|max:150',
            'education.*.passing_year'   => 'nullable|integer|min:1950|max:' . (date('Y') + 6),
            'education.*.result'         => 'nullable|string|max:60',
        ];
    }

    /**
     * Employment status onujayi probation / confirmation data thik kora.
     *  - Auto mode: confirmation_date server-e hishab hoy (joining date + duration)
     *  - Manual mode: duration fields faka
     *  - Probation chhara onno status-e probation_end_date faka
     *  - Internship / trainee-te confirmation lage na
     *
     * employment_status request-e na thakle (jemon HR-er purono form) kichu bodlay na.
     */
    private function normalizeEmploymentData(array $data, $fallbackHireDate = null): array
    {
        if (! array_key_exists('employment_status', $data) || $data['employment_status'] === null) {
            return $data;
        }

        $status = $data['employment_status'];

        if (! in_array($status, ['probation', 'permanent'], true)) {
            $data['confirmation_mode']          = null;
            $data['confirmation_duration']      = null;
            $data['confirmation_duration_unit'] = null;
            $data['confirmation_date']          = null;
        } else {
            $mode = $data['confirmation_mode'] ?? null;

            if ($mode === 'auto') {
                $hireDate = $data['hire_date'] ?? $fallbackHireDate;
                $duration = (int) ($data['confirmation_duration'] ?? 0);

                if ($hireDate && $duration > 0) {
                    $hire = Carbon::parse($hireDate);

                    $data['confirmation_date'] = (($data['confirmation_duration_unit'] ?? 'months') === 'days'
                        ? $hire->copy()->addDays($duration)
                        : $hire->copy()->addMonthsNoOverflow($duration)
                    )->toDateString();
                }
            } elseif ($mode === 'manual') {
                $data['confirmation_duration']      = null;
                $data['confirmation_duration_unit'] = null;
            }
        }

        if ($status !== 'probation') {
            $data['probation_end_date'] = null;
        }

        return $data;
    }

    /** Faka row bad diye education array porishkar kora */
    private function cleanEducation(array $rows): array
    {
        return collect($rows)
            ->filter(fn ($e) => is_array($e) && (filled($e['degree'] ?? null) || filled($e['institution'] ?? null)))
            ->map(fn ($e) => Arr::only($e, ['level', 'degree', 'institution', 'major', 'passing_year', 'result']))
            ->values()
            ->all();
    }

    /* =====================================================
     |  TL নিয়োগ / অপসারণ (একই কন্ট্রোলারে)
     ===================================================== */

    /** team_leads রেকর্ড তৈরি/আপডেট */
    private function syncTeamLeadRecord(Employee $employee): TL
    {
        return TL::updateOrCreate(
            ['employee_id' => $employee->id],
            [
                'name'     => $employee->name,
                'email'    => $employee->email,
                'password' => $employee->password,
                'role'     => 'team_lead',
            ]
        );
    }

    /** কর্মীকে TL বানানো + নির্বাচিত ডিপার্টমেন্টে hod_id বসানো */
    private function assignTeamLead(Employee $employee, array $departmentIds): void
    {
        DB::transaction(function () use ($employee, $departmentIds) {
            $employee->update(['role' => 'team_lead']);
            $this->syncTeamLeadRecord($employee);

            if ($departmentIds) {
                Department::whereIn('id', $departmentIds)->update(['hod_id' => $employee->id]);
            }
        });
    }

    /** TL সরানো: team_leads রেকর্ড মোছা, hod_id ফাঁকা করা */
    private function unassignTeamLead(Employee $employee, bool $resetRole = true): void
    {
        DB::transaction(function () use ($employee, $resetRole) {
            if ($resetRole) {
                $employee->update(['role' => 'employee']);
            }

            TL::where('employee_id', $employee->id)->delete();
            Department::where('hod_id', $employee->id)->update(['hod_id' => null]);
        });
    }

    /**
     * TL mode off: TL-ra shotti regular employee hoye jay.
     *  - role -> employee
     *  - team_leads record mochha (TL login bondho)
     *  - employee login (EmployeeUser) toiri
     *  - department.hod_id RAKHA hoy, jate mode on korle ager TL-der ferot ana jay
     */
    private function demoteTeamLeadsToEmployees(): void
    {
        $tlEmployees = Employee::where('role', 'team_lead')->get();

        // EmployeeUser table na thakle (ba employee login employees table-e hole) eta skip hobe
        $hasEmployeeUserTable = Schema::hasTable((new EmployeeUser)->getTable());

        foreach ($hasEmployeeUserTable ? $tlEmployees : [] as $emp) {
            EmployeeUser::updateOrCreate(
                ['employee_id' => $emp->id],
                [
                    'name'          => $emp->name,
                    'email'         => $emp->email,
                    'password'      => $emp->password,
                    'role'          => 'employee',
                    'department_id' => $emp->department_id,
                ]
            );
        }

        $ids = $tlEmployees->pluck('id');

        Employee::whereIn('id', $ids)->update(['role' => 'employee']);
        TL::whereIn('employee_id', $ids)->delete();
    }

    /** TL mode on: hod_id thaka employee-der abar TL banano */
    private function restoreTeamLeads(): void
    {
        $hodIds = Department::whereNotNull('hod_id')->pluck('hod_id')->unique();

        Employee::whereIn('id', $hodIds)
            ->where('role', 'employee')
            ->notInactive()
            ->get()
            ->each(function (Employee $emp) {
                $emp->update(['role' => 'team_lead']);
                // assignTeamLead()-er moto-i: shudhu TL record, Spatie role lage na
                $this->syncTeamLeadRecord($emp);
            });
    }

    /**
     * TL মোড চালু/বন্ধ (popup থেকে)। শুধু Super Admin।
     * এই রুট tl.enabled middleware-এর বাইরে থাকতে হবে, নইলে বন্ধ অবস্থায় আর চালু করা যাবে না।
     */
    public function updateTlMode(Request $request)
    {
        $this->requireSuperAdmin();

        $enable = $request->boolean('tl_module_enabled');

        DB::transaction(function () use ($enable) {
            Setting::set('tl_module_enabled', $enable ? '1' : '0');

            if ($enable) {
                $this->restoreTeamLeads();
                return;
            }

            // TL-ra regular employee hoye jay
            $this->demoteTeamLeadsToEmployees();

            // TL-er opekkhay thaka leave shorashori HR-e + HR-er notification
            $leaves   = Leave::with('employee')
                ->forActiveEmployees()
                ->where('requester_type', 'employee')
                ->where('status', 'pending')
                ->where('tl_status', 'pending')
                ->get();
            $hrAdmins = HrAdmin::all();

            foreach ($leaves as $leave) {
                $leave->update(['tl_status' => 'not_required']);

                foreach ($hrAdmins as $hr) {
                    LeaveNotification::create([
                        'leave_id'       => $leave->id,
                        'recipient_type' => 'hr',
                        'recipient_id'   => $hr->id,
                        'type'           => 'leave_request',
                        'message'        => ($leave->employee->name ?? 'An employee')
                            . ' has submitted a leave request for your review.',
                    ]);
                }
            }
        });

        return back()->with('success', $enable
            ? 'Team Lead mode enabled. Previous Team Leads restored.'
            : 'Team Lead mode disabled. All Team Leads are now regular employees and pending leave requests go directly to HR.');
    }

    public function toggleTeamLead(Request $request, Employee $employee)
    {
        $this->ensureTlEnabled();

        if ($error = $this->inactiveError($employee)) {
            return $error;
        }

        // HR: সরাসরি নয়, Super Admin-এর কাছে অনুরোধ
        if ($this->isHr()) {
            if ($employee->role === 'team_lead') {
                return back()->with('info', 'This employee is already a Team Lead.');
            }

            $exists = Notification::where('type', 'tl_assignment_request')
                ->where('employee_id', $employee->id)
                ->where('status', 'pending')
                ->exists();

            if ($exists) {
                return back()->with('info', 'Request already pending for this employee.');
            }

            Notification::create([
                'type'         => 'tl_assignment_request',
                'employee_id'  => $employee->id,
                'requested_by' => auth('Hr')->id(),
                'message'      => auth('Hr')->user()->name . ' wants to assign ' . $employee->name . ' as Team Lead.',
                'status'       => 'pending',
            ]);

            return back()->with('success', 'Request sent to Admin for approval.');
        }

        // Super Admin: সরাসরি
        $this->requireSuperAdmin();

        if ($employee->role === 'team_lead') {
            $this->unassignTeamLead($employee);
            return back()->with('success', $employee->name . ' is no longer a Team Lead.');
        }

        $this->assignTeamLead($employee, $this->resolveDepartmentIds($request, $employee));

        return back()->with('success', $employee->name . ' is now a Team Lead.');
    }

    public function cancelTlRequest(int $id)
    {
        $this->ensureTlEnabled();

        $query = Notification::where('id', $id)
            ->where('type', 'tl_assignment_request')
            ->where('status', 'pending');

        // HR শুধু নিজের অনুরোধ বাতিল করতে পারবে
        if ($this->isHr()) {
            $query->where('requested_by', auth('Hr')->id());
        }

        $query->delete();

        return back()->with('success', 'TL request cancelled.');
    }

    public function approveTlRequest(Request $request, int $id)
    {
        $this->ensureTlEnabled();
        $this->requireSuperAdmin();

        $notification = Notification::where('type', 'tl_assignment_request')
            ->where('status', 'pending')
            ->findOrFail($id);

        $employee = Employee::findOrFail($notification->employee_id);

        if ($error = $this->inactiveError($employee)) {
            return $error;
        }

        $this->assignTeamLead($employee, $this->resolveDepartmentIds($request, $employee));

        $notification->update(['status' => 'approved', 'read_at' => now()]);

        return back()->with('success', 'TL request approved.');
    }

    public function rejectTlRequest(int $id)
    {
        $this->ensureTlEnabled();
        $this->requireSuperAdmin();

        $notification = Notification::where('type', 'tl_assignment_request')
            ->where('status', 'pending')
            ->findOrFail($id);

        $notification->update(['status' => 'rejected', 'read_at' => now()]);

        return back()->with('success', 'TL request rejected.');
    }

    /* =====================================================
     |  কর্মী তালিকা ও CRUD
     ===================================================== */

    /**
     * Default: active + pending. ?status=inactive dile shudhu inactive-ra.
     * Inactive-der profile (show) shobsomoy dekha jay, kintu onno kothao dekha jay na.
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('status') === 'inactive' ? 'inactive' : 'active';

        $employees = Employee::with('department')
            ->when(
                $statusFilter === 'inactive',
                fn ($q) => $q->inactive(),
                fn ($q) => $q->notInactive()
            )
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $departments   = Department::orderBy('name')->get();
        // "Total employees" shudhu active-der. Inactive alada count hoy, total-e dhoray na.
        $totalActive   = Employee::active()->count();
        $inactiveCount = Employee::inactive()->count();

        return view($this->getView('employee.index'), compact('employees', 'departments', 'statusFilter', 'totalActive', 'inactiveCount'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view($this->getView('employee.create'), compact('departments'));
    }

    public function store(Request $request)
    {
        $isHr = $this->isHr();

        // HR শুধু সাধারণ কর্মী তৈরি করতে পারবে; TL নিয়োগ অনুরোধের মাধ্যমে
        $roles = $isHr ? ['employee'] : ['employee', 'hr_admin'];
        if (! $isHr && Setting::tlEnabled()) {
            $roles[] = 'team_lead';
        }

        // Password form theke ashe na: auto-generate hoye email-e jay
        $validated = $request->validate(array_merge([
            'name'                           => 'required|string|max:255',
            'email'                          => 'required|email|unique:employees,email',
            'phone'                          => 'nullable|string|max:255',
            'employee_id'                    => 'nullable|string|max:255|unique:employees,employee_id',
            'nid'                            => 'required|string|max:255|unique:employees,nid',
            'profile_picture'                => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date_of_birth'                  => 'nullable|date',
            'gender'                         => 'nullable|in:male,female,other',
            'address'                        => 'nullable|string|max:255',
            'emergency_contact_name'         => 'nullable|string|max:255',
            'emergency_contact_phone'        => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'department_id'                  => 'required|exists:departments,id',
            'designation'                    => 'required|string|max:255',
            'role'                           => ['required', Rule::in($roles)],
            'hire_date'                      => 'nullable|date|required_if:confirmation_mode,auto',
            'status'                         => 'nullable|in:pending,active,inactive',
        ], $this->hrDetailRules($request)));

        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request->file('profile_picture')->store('employees', 'public');
        }

        // Username = Employee ID (faka thakle auto: SH-0001...)
        $validated['employee_id'] = $validated['employee_id'] ?? $this->generateEmployeeId();

        // Placeholder password: asol password issueCredentials()-e toiri hoye email-e jay
        $validated['password'] = Hash::make(Str::random(40));
        $validated['status']   = $isHr ? 'pending' : ($validated['status'] ?? 'active');

        // Employment status na pathale (purono form) default permanent
        $validated['employment_status'] = $validated['employment_status'] ?? 'permanent';
        $validated = $this->normalizeEmploymentData($validated);

        // Education alada table-e jabe, employees table-e na
        $educationRows = $this->cleanEducation($validated['education'] ?? []);
        unset($validated['education']);

        $employee = DB::transaction(function () use ($validated, $isHr, $educationRows) {
            $employee = Employee::create($validated);

            if ($educationRows) {
                $employee->educations()->createMany($educationRows);
            }

            if ($validated['role'] === 'hr_admin') {
                $hrAdmin = HrAdmin::create([
                    'name'     => $validated['name'],
                    'email'    => $validated['email'],
                    'password' => $validated['password'],
                    'role'     => 'hr_admin',
                ]);
                $hrAdmin->assignRole('hr_admin');
            }

            if ($validated['role'] === 'team_lead') {
                // TL রেকর্ড + কর্মীর ডিপার্টমেন্টে hod_id
                $teamLead = $this->syncTeamLeadRecord($employee);
                $teamLead->assignRole('team_lead');
                Department::where('id', $employee->department_id)->update(['hod_id' => $employee->id]);
            }

            if ($validated['role'] === 'employee') {
                EmployeeUser::create([
                    'employee_id'   => $employee->id,
                    'name'          => $validated['name'],
                    'email'         => $validated['email'],
                    'password'      => $validated['password'],
                    'role'          => 'employee',
                    'department_id' => $validated['department_id'],
                ]);
            }

            if ($isHr) {
                Notification::create([
                    'type'         => 'employee_creation',
                    'employee_id'  => $employee->id,
                    'requested_by' => auth('Hr')->id(),
                    'message'      => auth('Hr')->user()->name . ' has created a new employee: ' . $validated['name'],
                    'status'       => 'pending',
                ]);
            }

            return $employee;
        });

        // Super Admin: sathe sathe login details email.
        // HR: pending thake, Super Admin approve korle (approve()) email jabe.
        $mailed = $isHr ? null : $this->issueCredentials($employee);

        $redirect = redirect()->route($this->getRoute('employee.index'))
            ->with('success', $isHr
                ? 'Employee created. Login details will be emailed once Admin approves.'
                : 'Employee created successfully.' . ($mailed ? ' Login details were emailed to ' . $employee->email . '.' : ''));

        return $mailed === false
            ? $redirect->with('error', 'Employee saved, but the login email could not be sent. Check the mail settings, then use "Resend login details".')
            : $redirect;
    }

    /** Inactive employee-er profile-o ekhane dekha jay (view-te "Inactive" banner dekhao, action button lukao) */
    public function show(Employee $employee)
    {
        $employee->load(['department', 'educations']);

        return view($this->getView('employee.show'), compact('employee'));
    }

    public function edit(Employee $employee)
    {
        // Inactive employee: shudhu Super Admin (reactivate korar jonno) edit korte pare
        if ($employee->isInactive() && $this->isHr()) {
            return redirect()->route($this->getRoute('employee.show'), $employee)
                ->with('error', 'Inactive employees cannot be edited. Ask Super Admin to reactivate this employee first.');
        }

        $employee->load('educations');
        $departments = Department::orderBy('name')->get();

        // Edit view-e: old('education', $educationRows) diye row gulo bhore dao
        $educationRows = $employee->educations
            ->map(fn ($e) => $e->only(['level', 'degree', 'institution', 'major', 'passing_year', 'result']))
            ->values()
            ->all();

        return view($this->getView('employee.edit'), compact('employee', 'departments', 'educationRows'));
    }

    public function update(Request $request, Employee $employee)
    {
        $isHr = $this->isHr();

        if ($employee->isInactive() && $isHr) {
            return redirect()->route($this->getRoute('employee.show'), $employee)
                ->with('error', 'Inactive employees cannot be edited. Ask Super Admin to reactivate this employee first.');
        }

        $oldRole   = $employee->role;
        $oldStatus = $employee->status;

        $rules = array_merge([
            'name'                           => 'required|string|max:255',
            'email'                          => 'required|email|unique:employees,email,' . $employee->id,
            'phone'                          => 'nullable|string|max:255',
            'employee_id'                    => 'nullable|string|max:255|unique:employees,employee_id,' . $employee->id,
            'nid'                            => 'required|string|max:255|unique:employees,nid,' . $employee->id,
            'profile_picture'                => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date_of_birth'                  => 'nullable|date',
            'gender'                         => 'nullable|in:male,female,other',
            'address'                        => 'nullable|string|max:255',
            'emergency_contact_name'         => 'nullable|string|max:255',
            'emergency_contact_phone'        => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'department_id'                  => 'required|exists:departments,id',
            'designation'                    => 'required|string|max:255',
            'hire_date'                      => 'nullable|date',
            'password'                       => 'nullable|string|min:8',
        ], $this->hrDetailRules($request));

        // রোল ও স্ট্যাটাস শুধু Super Admin বদলাতে পারবে (HR পারবে না)
        if (! $isHr) {
            $roles = ['employee', $oldRole];
            if (Setting::tlEnabled()) {
                $roles[] = 'team_lead';
            }

            $rules['role']   = ['required', Rule::in(array_unique($roles))];
            $rules['status'] = 'required|in:pending,active,inactive';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request->file('profile_picture')->store('employees', 'public');
        }

        $manualPassword = ! empty($validated['password']);

        if ($manualPassword) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated = $this->normalizeEmploymentData($validated, $employee->hire_date);

        // Education sync: form-e hidden "education_submitted" thakle sob row bodle new row boshe.
        // (Sob row remove korle-o 'education' key ashe na, tai ei marker dorkar.)
        $syncEducation = $request->boolean('education_submitted') || array_key_exists('education', $validated);
        $educationRows = $this->cleanEducation($validated['education'] ?? []);
        unset($validated['education']);

        DB::transaction(function () use ($employee, $validated, $oldRole, $oldStatus, $syncEducation, $educationRows) {
            $employee->update($validated);
            $employee->refresh();

            if ($syncEducation) {
                $employee->educations()->delete();

                if ($educationRows) {
                    $employee->educations()->createMany($educationRows);
                }
            }

            $newRole = $employee->role;

            if ($oldRole !== 'team_lead' && $newRole === 'team_lead') {
                $this->assignTeamLead($employee, array_filter([$employee->department_id]));
            } elseif ($oldRole === 'team_lead' && $newRole !== 'team_lead') {
                $this->unassignTeamLead($employee, resetRole: false);
            } elseif ($newRole === 'team_lead') {
                // নাম/ইমেইল/পাসওয়ার্ড বদলালে TL রেকর্ডও মিলিয়ে রাখা
                $this->syncTeamLeadRecord($employee);
            }

            // Notun kore inactive hole: TL role, hod_id, pending TL request shoriye dao
            if ($oldStatus !== 'inactive' && $employee->status === 'inactive') {
                $this->handleDeactivation($employee);
            }
        });

        $redirect = redirect()->route($this->getRoute('employee.index'))
            ->with('success', 'Employee updated successfully.');

        // Inactive theke active (reactivate): notun login details email (manual password dile na)
        if ($oldStatus === 'inactive' && $employee->status === 'active' && ! $manualPassword) {
            return $this->issueCredentials($employee->fresh())
                ? $redirect->with('success', 'Employee reactivated. New login details were emailed to ' . $employee->email . '.')
                : $redirect->with('error', 'Employee reactivated, but the login email could not be sent. Use "Resend login details".');
        }

        return $redirect;
    }

    public function destroy(Employee $employee)
    {
        DB::transaction(function () use ($employee) {
            Notification::where('employee_id', $employee->id)->delete();
            TL::where('employee_id', $employee->id)->delete();
            Department::where('hod_id', $employee->id)->update(['hod_id' => null]);

            // employee_educations: cascadeOnDelete foreign key diye nijei mochhe
            $employee->delete();
        });

        return redirect()->route($this->getRoute('employee.index'))
            ->with('success', 'Employee deleted successfully.');
    }

    /* =====================================================
     |  ছুটির Final Approval (শুধু Super Admin)
     |  HR approve করলে hr_status = approved হয়, status pending থাকে।
     |  Super Admin approve করলেই status = approved (final)।
     ===================================================== */

    /** HR approve kora, Super Admin-er final approval-er opekkhay thaka leave */
    public function leaveApprovals()
    {
        $this->requireSuperAdmin();

        $leaves = Leave::forActiveEmployees()
            ->where('status', 'pending')
            ->where('hr_status', 'approved')
            ->with(['employee.department', 'leaveType'])
            ->latest()
            ->paginate(10);

        return view('admin.leave_approvals.index', compact('leaves'));
    }

    /** Shudhu HR-approved ar ekhono pending leave final kora jay */
    private function leaveNotFinalizable(Leave $leave)
    {
        $leave->loadMissing('employee');

        if ($leave->employee && $leave->employee->isInactive()) {
            return back()->with('error', 'This employee is inactive, so the leave request cannot be processed.');
        }

        if ($leave->status !== 'pending') {
            return back()->with('error', 'This leave request has already been processed.');
        }

        if ($leave->hr_status !== 'approved') {
            return back()->with('error', 'HR approval is required before final approval.');
        }

        return null;
    }

    public function approveLeave(Leave $leave)
    {
        $this->requireSuperAdmin();

        if ($error = $this->leaveNotFinalizable($leave)) {
            return $error;
        }

        $leave->update(['status' => 'approved']);

        LeaveNotification::create([
            'leave_id'       => $leave->id,
            'recipient_type' => 'employee',
            'recipient_id'   => $leave->employee_id,
            'type'           => 'admin_approved',
            'message'        => 'Your leave request has been approved.',
        ]);

        return back()->with('success', 'Leave approved (final).');
    }

    public function rejectLeave(Leave $leave)
    {
        $this->requireSuperAdmin();

        if ($error = $this->leaveNotFinalizable($leave)) {
            return $error;
        }

        $leave->update(['status' => 'rejected']);

        LeaveNotification::create([
            'leave_id'       => $leave->id,
            'recipient_type' => 'employee',
            'recipient_id'   => $leave->employee_id,
            'type'           => 'admin_rejected',
            'message'        => 'Your leave request has been rejected by Admin.',
        ]);

        return back()->with('success', 'Leave rejected (final).');
    }

    /* =====================================================
     |  CSV
     ===================================================== */

    /** Default: inactive bad. ?status=inactive dile shudhu inactive-ra */
    public function exportCsv(Request $request)
    {
        $fileName  = 'employees.csv';
        $employees = Employee::with('department')
            ->when(
                $request->query('status') === 'inactive',
                fn ($q) => $q->inactive(),
                fn ($q) => $q->notInactive()
            )
            ->latest()
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($employees) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Bank details sensitive, tai CSV-te rakha hoyni
            fputcsv($file, [
                'Employee ID', 'NID', 'Name', 'Email', 'Phone',
                'Department', 'Designation', 'Role', 'Hire Date',
                'Employment Status', 'Probation End Date', 'Confirmation Date', 'Work Status',
                'Address', 'Emergency Contact Name', 'Emergency Contact Phone',
                'Emergency Contact Relationship', 'Created At',
            ]);

            foreach ($employees as $employee) {
                fputcsv($file, [
                    $employee->employee_id,
                    $employee->nid,
                    $employee->name,
                    $employee->email,
                    $employee->phone,
                    $employee->department->name ?? '',
                    $employee->designation,
                    $employee->role,
                    $employee->hire_date,
                    $employee->employment_status,
                    optional($employee->probation_end_date)->format('Y-m-d'),
                    optional($employee->confirmation_date)->format('Y-m-d'),
                    $employee->status,
                    $employee->address,
                    $employee->emergency_contact_name,
                    $employee->emergency_contact_phone,
                    $employee->emergency_contact_relationship,
                    optional($employee->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fileName, $headers);
    }

    /* =====================================================
     |  নতুন কর্মী অনুমোদন (Super Admin)
     ===================================================== */

    public function EmployeeCreationIndex(int $id)
    {
        $employee = Employee::findOrFail($id);

        return view($this->getView('employee.employee_request'), compact('employee'));
    }

    public function EmployeeCreationView(Employee $employee)
    {
        $employee->load(['department', 'educations']);

        return view($this->getView('employee.employee_request_view'), compact('employee'));
    }

    public function approve(Employee $employee)
    {
        $this->requireSuperAdmin();

        $employee->update(['status' => 'active']);

        Notification::where('employee_id', $employee->id)
            ->where('type', 'employee_creation')
            ->where('status', 'pending')
            ->update(['status' => 'approved', 'read_at' => now()]);

        // HR-created employee: approve howar por login details email
        $mailed = $this->issueCredentials($employee->fresh());

        $redirect = back()->with('success', $employee->name . ' approved successfully.'
            . ($mailed ? ' Login details were emailed to ' . $employee->email . '.' : ''));

        return $mailed
            ? $redirect
            : $redirect->with('error', 'Approved, but the login email could not be sent. Check the mail settings, then use "Resend login details".');
    }

    public function reject(Employee $employee)
    {
        $this->requireSuperAdmin();

        $employee->update(['status' => 'inactive']);
        $this->handleDeactivation($employee->fresh());

        Notification::where('employee_id', $employee->id)
            ->where('type', 'employee_creation')
            ->where('status', 'pending')
            ->update(['status' => 'rejected', 'read_at' => now()]);

        return back()->with('success', $employee->name . ' rejected.');
    }
}