<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function dashboard(Request $request)
    {
        $employee = auth('employee')->user();
        $today    = today();

        /* ---------- ১. ছুটির ব্যালেন্স (রিং চার্ট) ---------- */
        $leaveTypes = LeaveType::where('is_active', 1)->get();

        $used = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->selectRaw('leave_type_id, SUM(duration) as used_days')
            ->groupBy('leave_type_id')
            ->pluck('used_days', 'leave_type_id');

        $balances = $leaveTypes->map(function ($type) use ($used) {
            $usedDays = (int) ($used[$type->id] ?? 0);

            return (object) [
                'name'      => $type->name,
                'allowed'   => (int) $type->days_allowed,
                'used'      => $usedDays,
                'remaining' => max(0, $type->days_allowed - $usedDays),
            ];
        })->take(4);

        /* ---------- ২. টিম (একই ডিপার্টমেন্টের সক্রিয় কর্মী) ---------- */
        $team = Employee::where('department_id', $employee->department_id)
            ->where('status', 'active')
            ->where('id', '!=', $employee->id)
            ->orderBy('name')
            ->limit(6)
            ->get();

        $todayLeaves = Leave::with('leaveType')
            ->where('status', 'approved')
            ->whereIn('employee_id', $team->pluck('id'))
            ->whereDate('from_date', '<=', $today)
            ->whereDate('to_date', '>=', $today)
            ->get()
            ->keyBy('employee_id');

        /* ---------- ৩. সাপ্তাহিক ক্যালেন্ডার ---------- */
        $weekOffset = (int) $request->query('week', 0);
        $weekStart  = $today->copy()->startOfWeek(Carbon::SUNDAY)->addWeeks($weekOffset);
        $weekEnd    = $weekStart->copy()->addDays(6);
        $days       = collect(range(0, 6))->map(fn ($i) => $weekStart->copy()->addDays($i));

        $calendarRows = collect([$employee])->merge($team);

        // সহকর্মীদের শুধু approved ছুটি; নিজের pending-ও দেখাবে
        $weekLeaves = Leave::with('leaveType')
            ->whereIn('employee_id', $calendarRows->pluck('id'))
            ->where(function ($q) use ($employee) {
                $q->where('status', 'approved')
                  ->orWhere(fn ($q2) => $q2->where('employee_id', $employee->id)->where('status', 'pending'));
            })
            ->whereDate('from_date', '<=', $weekEnd)
            ->whereDate('to_date', '>=', $weekStart)
            ->get()
            ->groupBy('employee_id');

        /* ---------- ৪. সরকারি ছুটি (ঐচ্ছিক) ----------
           holidays টেবিল (date, name) যোগ করলে নিচের লাইন বদলান:
           $holidays = \App\Models\Holiday::whereDate('date', '>=', $today)->orderBy('date')->limit(8)->get();
        */
        $holidays     = collect();
        $holidayDates = $holidays->mapWithKeys(
            fn ($h) => [Carbon::parse($h->date)->toDateString() => $h->name]
        );

        /* ---------- ৫. সাম্প্রতিক ছুটির রেকর্ড ---------- */
        $recentLeaves = Leave::with('leaveType')
            ->where('employee_id', $employee->id)
            ->latest()
            ->limit(5)
            ->get();

        $hrManager = HrAdmin::first();

        /* ---------- ৬. নোটিফিকেশন (লেআউটের বেল আইকনের জন্য) ---------- */
        $unreadNotifications = LeaveNotification::where('recipient_type', 'employee')
            ->where('recipient_id', $employee->id)
            ->whereNull('read_at')
            ->latest()
            ->get();

        $unreadCount = $unreadNotifications->count();

        return view('employee.dashboard', compact(
            'balances', 'team', 'todayLeaves',
            'weekOffset', 'days', 'calendarRows', 'weekLeaves',
            'holidays', 'holidayDates',
            'recentLeaves', 'hrManager',
            'unreadNotifications', 'unreadCount'
        ));
    }

    public function notificationsIndex()
    {
        $employee = auth('employee')->user();

        $notifications = LeaveNotification::where('recipient_type', 'employee')
            ->where('recipient_id', $employee->id)
            ->with('leave.leaveType')
            ->latest()
            ->paginate(15);

        return view('employee.notifications.index', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        // শুধু নিজের নোটিফিকেশন read করা যাবে
        LeaveNotification::where('id', $id)
            ->where('recipient_type', 'employee')
            ->where('recipient_id', auth('employee')->id())
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        LeaveNotification::where('recipient_type', 'employee')
            ->where('recipient_id', auth('employee')->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function leave_history()
    {
        $employee = auth('employee')->user();

        $query = Leave::where('employee_id', $employee->id)
            ->with('leaveType')
            ->latest();

        $filter = request('filter', 'all');

        if (in_array($filter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $filter);
        }

        $leaves = $query->paginate(10)->withQueryString();

        $baseQuery = Leave::where('employee_id', $employee->id);

        $totalCount    = (clone $baseQuery)->count();
        $pendingCount  = (clone $baseQuery)->where('status', 'pending')->count();
        $approvedCount = (clone $baseQuery)->where('status', 'approved')->count();
        $rejectedCount = (clone $baseQuery)->where('status', 'rejected')->count();

        return view('employee.history.index', compact(
            'leaves', 'filter',
            'totalCount', 'pendingCount', 'approvedCount', 'rejectedCount'
        ));
    }
}