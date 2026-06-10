<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        if ($user->hasAnyRole(['admin', 'hr', 'manager'])) {
            $leaveRequests = LeaveRequest::with('user', 'leaveType')
                ->where(function ($q) use ($user) {
                    $q->whereIn('status', ['pending'])
                      ->orWhere('user_id', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            $leaveRequests = LeaveRequest::with('leaveType')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('leave-requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        $leaveTypes = LeaveType::all();
        return view('leave-requests.create', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date' => 'required|date|after_or_equal:today',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'nullable|string|max:1000',
        ]);

        $from = Carbon::parse($data['from_date']);
        $to = Carbon::parse($data['to_date']);

        // Calculate working days (exclude weekends and holidays)
        $holidays = Holiday::where(function ($q) use ($from, $to) {
            $q->whereBetween('date', [$from, $to])
              ->orWhere('is_recurring', true);
        })->get();

        $days = 0;
        $current = $from->copy();
        while ($current->lte($to)) {
            if (!$current->isWeekend()) {
                $isHoliday = $holidays->contains(function ($holiday) use ($current) {
                    if ($holiday->is_recurring) {
                        return $holiday->date->format('m-d') === $current->format('m-d');
                    }
                    return $holiday->date->format('Y-m-d') === $current->format('Y-m-d');
                });
                if (!$isHoliday) {
                    $days++;
                }
            }
            $current->addDay();
        }

        if ($days < 1) {
            return back()->withErrors(['error' => 'No working days selected.']);
        }

        // Check if they have overlapping leave
        $overlap = LeaveRequest::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($from, $to) {
                $q->whereBetween('from_date', [$from, $to])
                  ->orWhereBetween('to_date', [$from, $to])
                  ->orWhere(function ($q) use ($from, $to) {
                      $q->where('from_date', '<=', $from)
                        ->where('to_date', '>=', $to);
                  });
            })->exists();

        if ($overlap) {
            return back()->withErrors(['error' => 'You already have a leave request for this period.']);
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        LeaveRequest::create($data);

        return redirect()->route('leave-requests.index')->with('success', 'Leave request submitted.');
    }

    public function approve(LeaveRequest $leaveRequest)
    {
        if (!Auth::user()->can('approve leave') && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('leave-requests.index')->with('success', 'Leave approved.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        if (!Auth::user()->can('approve leave') && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $request->validate(['reason' => 'required|string|max:1000']);

        $leaveRequest->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'reason' => $request->reason,
        ]);

        return redirect()->route('leave-requests.index')->with('success', 'Leave rejected.');
    }

    public function cancel(LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        if (!in_array($leaveRequest->status, ['pending', 'approved'])) {
            return back()->withErrors(['error' => 'This leave cannot be cancelled.']);
        }

        $leaveRequest->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()->route('leave-requests.index')->with('success', 'Leave cancelled.');
    }
}
