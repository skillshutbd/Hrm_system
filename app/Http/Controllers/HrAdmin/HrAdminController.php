<?php

namespace App\Http\Controllers\HrAdmin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\LeaveType;
use App\Models\Notification;
use App\Models\Setting;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class HrAdminController extends Controller
{
    private function waitingForTl(Leave $leave): bool
    {
        return Setting::tlEnabled() && $leave->tl_status === 'pending';
    }

    private function awaitingHr($query)
    {
        return $query->where('status', 'pending')
            ->where(fn ($q) => $q->whereNull('hr_status')->orWhere('hr_status', 'pending'))
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            });
    }

    private function buildLeaveActivities(bool $tlEnabled, ?int $limit = null): Collection
    {
        $query = Leave::with(['employee', 'leaveType'])
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->where(function ($q) use ($tlEnabled) {
                $q->whereIn('status', ['approved', 'rejected'])
                  ->orWhere('hr_status', 'approved');

                if ($tlEnabled) {
                    $q->orWhereIn('tl_status', ['recommended', 'not_recommended']);
                }
            })
            ->latest('updated_at');

        if ($limit !== null) {
            $query->take($limit);
        }

        return $query->get()->map(function ($leave) {
            $title = $leave->employee->name ?? 'Employee';

            if ($leave->status === 'approved') {
                $desc = 'Leave request approved';
                $icon = 'bi-check-circle-fill';
                $type = 'approved';
            } elseif ($leave->status === 'rejected') {
                $desc = 'Leave request rejected';
                $icon = 'bi-x-circle-fill';
                $type = 'rejected';
            } elseif ($leave->hr_status === 'approved') {
                $desc = 'Leave approved by HR, awaiting Super Admin final approval';
                $icon = 'bi-hourglass-split';
                $type = 'pending';
            } elseif ($leave->tl_status === 'recommended') {
                $desc = 'Leave recommended by Team Lead, awaiting final approval';
                $icon = 'bi-hourglass-split';
                $type = 'pending';
            } elseif ($leave->tl_status === 'not_recommended') {
                $desc = 'Leave declined by Team Lead';
                $icon = 'bi-x-circle';
                $type = 'rejected';
            } else {
                $desc = 'Leave status updated';
                $icon = 'bi-info-circle';
                $type = 'info';
            }

            return (object) [
                'category'   => 'leave',
                'type'       => $type,
                'icon'       => $icon,
                'title'      => $title,
                'desc'       => $desc,
                'approver'   => $leave->approver_type ?? null,
                'created_at' => $leave->updated_at,
            ];
        });
    }

    private function buildGeneralActivities(bool $tlEnabled, ?int $limit = null): Collection
    {
        $query = Notification::query()
            ->when(! $tlEnabled, fn ($q) => $q->where('type', '!=', 'tl_assignment_request'))
            ->latest('updated_at');

        if ($limit !== null) {
            $query->take($limit);
        }

        $titleMap = [
            'tl_assignment_request' => 'Team Lead Assignment',
            'employee_creation'     => 'New Employee',
        ];
        $iconMap = [
            'pending'  => 'bi-hourglass-split',
            'approved' => 'bi-check-circle-fill',
            'rejected' => 'bi-x-circle-fill',
        ];

        return $query->get()->map(fn ($notif) => (object) [
            'category'   => $notif->type,
            'type'       => $notif->status,
            'icon'       => $iconMap[$notif->status] ?? 'bi-bell',
            'title'      => $titleMap[$notif->type] ?? 'System Update',
            'desc'       => $notif->message,
            'approver'   => null,
            'created_at' => $notif->updated_at,
        ]);
    }

    public function dashboard()
    {
        $tlEnabled = Setting::tlEnabled();

        $totalEmployees   = Employee::where('status', '!=', 'inactive')->count();
        $totalDepartments = Department::count();
        $totalTeamLeads   = $tlEnabled ? Employee::where('role', 'team_lead')->where('status', '!=', 'inactive')->count() : 0;

        $leaveQueue = $this->awaitingHr(Leave::query())
            ->with(['employee.department', 'leaveType'])
            ->latest()
            ->take(5)
            ->get();

        $pendingApprovals = $this->awaitingHr(Leave::query())
            ->when($tlEnabled, fn ($q) => $q->where('tl_status', '!=', 'pending'))
            ->count();

        $monthlyLeaves = array_fill(1, 12, 0);
        Leave::whereYear('created_at', now()->year)
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->get(['id', 'created_at'])
            ->each(function ($leave) use (&$monthlyLeaves) {
                $monthlyLeaves[(int) $leave->created_at->month]++;
            });

        $leaveApplications = Leave::with(['employee', 'leaveType'])
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->latest()
            ->take(3)
            ->get();

        $approvedLeaves = Leave::with(['employee.department', 'leaveType'])
            ->where('status', 'approved')
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->latest()
            ->take(4)
            ->get();

        $statusCounts = Employee::where('status', '!=', 'inactive')
            ->pluck('employment_status')
            ->map(fn ($s) => $s ?: 'permanent')
            ->countBy();

        $employeeStatus = [
            ['label' => 'Permanent',  'count' => (int) ($statusCounts['permanent'] ?? 0),  'color' => '#3B82F6'],
            ['label' => 'Probation',  'count' => (int) ($statusCounts['probation'] ?? 0),  'color' => '#F59E0B'],
            ['label' => 'Internship', 'count' => (int) ($statusCounts['internship'] ?? 0), 'color' => '#10B981'],
            ['label' => 'Trainee',    'count' => (int) ($statusCounts['trainee'] ?? 0),    'color' => '#8B5CF6'],
        ];

        $recentEmployees = Employee::with('department')
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        $recentLeaveActivity = $this->buildLeaveActivities($tlEnabled, 10)
            ->concat($this->buildGeneralActivities($tlEnabled, 10))
            ->sortByDesc('created_at')
            ->take(6)
            ->values();

        return view('hr.hr_admin', compact(
            'totalEmployees', 'totalDepartments', 'totalTeamLeads', 'leaveQueue',
            'pendingApprovals', 'monthlyLeaves', 'leaveApplications', 'approvedLeaves',
            'employeeStatus', 'recentEmployees', 'recentLeaveActivity', 'tlEnabled'
        ));
    }

    /**
     * Employee Directory: Shows ALL employees (Active, Inactive, Pending)
     */
       /**
     * Employee Directory: Shows ALL employees (Active, Inactive, Pending)
     * Default view: Active only.
     */
    public function employeeDirectory()
    {
        // If no status is selected in the URL, default to 'active'
        $statusFilter = request('status') ?: 'active';

        $employees = Employee::with('department')
            ->when(request('department_id'), function ($query) {
                $query->where('department_id', request('department_id'));
            })
            ->when(request('role'), function ($query) {
                $query->where('role', request('role'));
            })
            // Apply the status filter (defaults to 'active' if empty)
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        // Fetch pending notifications for the "Pending Approvals" panel
        $pendingNotifications = Notification::with(['employee.department'])
            ->where('type', 'employee_creation')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('hr.employee.index', compact('employees', 'pendingNotifications'));
    }

    /**
     * Show individual employee profile (Including Inactive ones)
     */
    public function showEmployee(Employee $employee)
    {
        $employee->load(['department', 'educations']);
        return view('hr.employee.show', compact('employee'));
    }

    public function employee_leave()
    {
        $tlEnabled = Setting::tlEnabled();

        $query = Leave::with(['employee.department', 'leaveType'])
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->latest();

        if (request('leave_type_id')) {
            $query->where('leave_type_id', request('leave_type_id'));
        }

        if (request('status') && request('status') !== 'all') {
            $query->where('status', request('status'));
        }

        if (request('from') && request('to')) {
            $query->whereDate('from_date', '>=', request('from'))
                  ->whereDate('to_date', '<=', request('to'));
        }

        $leaves = $query->paginate(10)->withQueryString();

        $leaves->getCollection()->each(function ($leave) {
            $leave->waiting_for_tl = $this->waitingForTl($leave);
            $leave->awaiting_admin = $leave->status === 'pending' && $leave->hr_status === 'approved';
        });

        $pendingCount = Leave::where('status', 'pending')
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->count();

        $approvedTodayCount = Leave::where('status', 'approved')
            ->whereDate('updated_at', today())
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->count();

        $onLeaveTodayCount = Leave::where('status', 'approved')
            ->whereDate('from_date', '<=', today())
            ->whereDate('to_date', '>=', today())
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->count();

        $staffOnLeave = Leave::with('employee')
            ->where('status', 'approved')
            ->whereDate('from_date', '<=', today())
            ->whereDate('to_date', '>=', today())
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->get();

        $leaveTypes = LeaveType::where('is_active', 1)->get();

        return view('hr.leave.index', compact(
            'leaves', 'pendingCount', 'approvedTodayCount', 'onLeaveTodayCount',
            'staffOnLeave', 'leaveTypes', 'tlEnabled'
        ));
    }

    public function show_leave(Leave $leave)
    {
        $leave->load(['employee.department', 'leaveType']);

        $tlEnabled    = Setting::tlEnabled();
        $waitingForTl  = $this->waitingForTl($leave);
        $awaitingAdmin = $leave->status === 'pending' && $leave->hr_status === 'approved';

        return view('hr.leave.show', compact('leave', 'tlEnabled', 'waitingForTl', 'awaitingAdmin'));
    }

    public function exportLeaveCsv()
    {
        $query = Leave::with(['employee.department', 'leaveType'])
            ->whereHas('employee', function ($q) {
                $q->where('status', '!=', 'inactive');
            })
            ->latest();

        if (request('leave_type_id')) {
            $query->where('leave_type_id', request('leave_type_id'));
        }

        if (request('status') && request('status') !== 'all') {
            $query->where('status', request('status'));
        }

        if (request('from') && request('to')) {
            $query->whereDate('from_date', '>=', request('from'))
                  ->whereDate('to_date', '<=', request('to'));
        }

        $leaves = $query->get();

        $fileName = 'leave_requests_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($leaves) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Employee Name', 'Designation', 'Department', 'Leave Type',
                'From Date', 'To Date', 'Duration (Days)', 'Reason',
                'TL Status', 'TL Note', 'Final Status', 'HR Note', 'Submitted At',
            ]);

            foreach ($leaves as $leave) {
                fputcsv($file, [
                    $leave->employee->name ?? '',
                    $leave->employee->designation ?? '',
                    $leave->employee->department->name ?? '',
                    $leave->leaveType->name ?? '',
                    \Carbon\Carbon::parse($leave->from_date)->format('Y-m-d'),
                    \Carbon\Carbon::parse($leave->to_date)->format('Y-m-d'),
                    $leave->duration,
                    $leave->reason,
                    $leave->tl_status,
                    $leave->tl_note,
                    $leave->status,
                    $leave->hr_note,
                    optional($leave->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fileName, $headers);
    }

    public function teamLeadAssignment()
    {
        $employees = Employee::where('status', '!=', 'inactive')->get();
        return view('hr.teamlead.index', compact('employees'));
    }

    public function approve(Leave $leave)
    {
        if ($leave->employee && $leave->employee->isInactive()) {
             return back()->with('error', 'Cannot approve leave for an inactive employee.');
        }

        if ($leave->status !== 'pending') {
            return back()->with('error', 'This leave request has already been processed.');
        }

        if ($leave->hr_status === 'approved') {
            return back()->with('error', 'This request is already approved by HR and is awaiting Super Admin approval.');
        }

        if ($this->waitingForTl($leave)) {
            return back()->with('error', 'This request is still waiting for Team Lead recommendation.');
        }

        $leave->update(['hr_status' => 'approved']);
        return redirect()->back()->with('success', 'Approved by HR. Sent to Super Admin for final approval.');
    }

    public function reject(Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', 'This leave request has already been processed.');
        }

        if ($leave->hr_status === 'approved') {
            return back()->with('error', 'This request is already sent to Super Admin for final approval.');
        }

        if ($this->waitingForTl($leave)) {
            return back()->with('error', 'This request is still waiting for Team Lead recommendation.');
        }

        $leave->update(['status' => 'rejected', 'hr_status' => 'rejected']);

        LeaveNotification::create([
            'leave_id'       => $leave->id,
            'recipient_type' => 'employee',
            'recipient_id'   => $leave->employee_id,
            'type'           => 'hr_rejected',
            'message'        => 'Your leave request has been rejected by HR.',
        ]);

        return redirect()->back()->with('success', 'Leave rejected.');
    }

    public function notificationsIndex()
    {
        $hr = auth('Hr')->user();

        $notifications = LeaveNotification::where('recipient_type', 'hr')
            ->where('recipient_id', $hr->id)
            ->with('leave.employee')
            ->latest()
            ->paginate(15);

        return view('hr.notifications.index', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notification = LeaveNotification::find($id);
        if ($notification) {
            $notification->update(['read_at' => now()]);
        }
        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        $hr = auth('Hr')->user();
        LeaveNotification::where('recipient_type', 'hr')
            ->where('recipient_id', $hr->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function employee_activity()
    {
        $filter    = request('filter', 'all');
        $tlEnabled = Setting::tlEnabled();

        $leaveActivities   = $this->buildLeaveActivities($tlEnabled);
        $generalActivities = $this->buildGeneralActivities($tlEnabled);

        $allActivities = $leaveActivities->concat($generalActivities)->sortByDesc('created_at')->values();

        $filteredActivities = match ($filter) {
            'leave'      => $allActivities->where('category', 'leave')->values(),
            'assignment' => $allActivities->where('category', 'tl_assignment_request')->values(),
            'employee'   => $allActivities->where('category', 'employee_creation')->values(),
            default      => $allActivities,
        };

        $perPage     = 15;
        $currentPage = (int) request()->get('page', 1);
        $activities  = new LengthAwarePaginator(
            $filteredActivities->forPage($currentPage, $perPage)->values(),
            $filteredActivities->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $totalActivities  = $allActivities->count();
        $leaveCount       = $leaveActivities->count();
        $assignmentCount  = $generalActivities->where('category', 'tl_assignment_request')->count();
        $employeeAddCount = $generalActivities->where('category', 'employee_creation')->count();

        return view('hr.employee_activity.index', compact(
            'activities', 'totalActivities', 'leaveCount', 'assignmentCount', 'employeeAddCount', 'filter'
        ));
    }
}