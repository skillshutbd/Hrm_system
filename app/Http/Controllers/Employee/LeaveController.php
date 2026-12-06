<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\LeaveType;
use App\Models\Setting;
use App\Models\TL;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::where('employee_id', auth('employee')->id())
            ->with('leaveType')
            ->latest()
            ->paginate(10);

        return view('employee.leave.index', compact('leaves'));
    }

    public function create()
    {
        $employeeId = auth('employee')->id();

        $leaveTypes = LeaveType::where('is_active', 1)->get();

        $usedByType = Leave::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->selectRaw('leave_type_id, SUM(duration) as used_days')
            ->groupBy('leave_type_id')
            ->pluck('used_days', 'leave_type_id');

        $pendingByType = Leave::where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->selectRaw('leave_type_id, SUM(duration) as pending_days')
            ->groupBy('leave_type_id')
            ->pluck('pending_days', 'leave_type_id');

        $totalAllowed    = $leaveTypes->sum('days_allowed');
        $totalUsed       = $usedByType->sum();
        $remainingLeaves = max(0, $totalAllowed - $totalUsed);

        $annual = $leaveTypes->first(fn ($t) => str_contains(strtolower($t->name), 'annual'));
        $sick   = $leaveTypes->first(fn ($t) => str_contains(strtolower($t->name), 'sick'));
        $casual = $leaveTypes->first(fn ($t) => str_contains(strtolower($t->name), 'casual'));

        $annualUsed    = $annual ? ($usedByType[$annual->id] ?? 0) : 0;
        $annualBalance = $annual ? max(0, $annual->days_allowed - $annualUsed) : 0;

        $sickUsed   = $sick   ? ($usedByType[$sick->id] ?? 0)   : 0;
        $casualUsed = $casual ? ($usedByType[$casual->id] ?? 0) : 0;

        return view('employee.leave.create', compact(
            'leaveTypes', 'remainingLeaves',
            'annual', 'sick', 'casual',
            'annualBalance', 'annualUsed', 'casualUsed',
            'usedByType', 'pendingByType'
        ));
    }

    public function store(Request $request)
    {
        $employee = auth('employee')->user();

        // Ekta pending abedon thakle notun abedon noy (SRS 3.4)
        if (Leave::where('employee_id', $employee->id)->where('status', 'pending')->exists()) {
            return back()->withInput()
                ->with('error', 'You already have a pending leave request.');
        }

        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date'     => 'required|date',
            'to_date'       => 'required|date|after_or_equal:from_date',
            'reason'        => [
                'required',
                'string',
                'max:1000',
                function ($attribute, $value, $fail) {
                    // Unicode-safe word count (Bangla + English)
                    $words = preg_split('/\s+/u', trim($value), -1, PREG_SPLIT_NO_EMPTY);
                    if (count($words) < 2) {
                        $fail('The reason must be at least 2 words.');
                    }
                },
            ],
            'attachment'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Working day gonona
        $from     = Carbon::parse($validated['from_date']);
        $to       = Carbon::parse($validated['to_date']);
        $duration = 0;

        for ($d = $from->copy(); $d <= $to; $d->addDay()) {
            // Weekend: Sat-Sun. Office-e Fri-Sat hole niche-r condition bodlao:
            // if (! ($d->isFriday() || $d->isSaturday())) {
            if (! $d->isWeekend()) {
                $duration++;
            }
        }

        if ($duration === 0) {
            return back()->withInput()
                ->with('error', 'The selected dates contain no working days.');
        }

        // Balance check
        $leaveType = LeaveType::findOrFail($validated['leave_type_id']);

        $used = Leave::where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->where('status', 'approved')
            ->sum('duration');

        $remaining = max(0, $leaveType->days_allowed - $used);

        if ($duration > $remaining) {
            return back()->withInput()
                ->with('error', "Insufficient balance. Remaining: {$remaining} day(s).");
        }

        // File save shob validation-er pore
        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('leave_attachments', 'public')
            : null;

        /*
         * TL recommendation lagbe kina:
         *  - TL mode chalu thakte hobe
         *  - Employee-er department-e hod_id thakte hobe ar hod sey nijе hobe na
         *  - Oi hod-er TL record thakte hobe
         * Jekono ekta na mille abedon shorashori HR-e jabe.
         */
        $tl    = null;
        $hodId = $employee->department?->hod_id;

        if (Setting::tlEnabled() && $hodId && (int) $hodId !== (int) $employee->id) {
            $tl = TL::where('employee_id', $hodId)->first();
        }

        $leave = Leave::create([
            'employee_id'    => $employee->id,
            'requester_type' => 'employee',
            'leave_type_id'  => $leaveType->id,
            'from_date'      => $validated['from_date'],
            'to_date'        => $validated['to_date'],
            'duration'       => $duration,
            'reason'         => $validated['reason'],
            'attachment'     => $attachmentPath,
            'status'         => 'pending',
            // 'skipped' use kora hoyeche jate enum column-e fail na kore.
            // Column string hole 'not_required'-o cholbe.
            'tl_status'      => $tl ? 'pending' : 'skipped',
            'hr_status'      => 'pending',
        ]);

        $message = $employee->name . ' has submitted a leave request for your review.';

        if ($tl) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'tl',
                'recipient_id'   => $tl->id,
                'type'           => 'leave_request',
                'message'        => $message,
            ]);
        } else {
            foreach (HrAdmin::all() as $hr) {
                LeaveNotification::create([
                    'leave_id'       => $leave->id,
                    'recipient_type' => 'hr',
                    'recipient_id'   => $hr->id,
                    'type'           => 'leave_request',
                    'message'        => $message,
                ]);
            }
        }

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Leave request submitted successfully.');
    }
}