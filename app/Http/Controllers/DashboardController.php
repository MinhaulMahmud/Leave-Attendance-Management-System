<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $data = [];

        if ($user->hasRole('admin') || $user->hasRole('hr')) {
            $data['totalUsers'] = User::count();
            $data['pendingLeaves'] = LeaveRequest::where('status', 'pending')->count();
            $data['todayPresent'] = Attendance::where('date', $today)->whereIn('status', ['present', 'late'])->count();
            $data['todayAbsent'] = Attendance::where('date', $today)->where('status', 'absent')->count();
            $data['recentLeaves'] = LeaveRequest::with('user', 'leaveType')
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        } elseif ($user->hasRole('manager')) {
            $subordinateIds = User::where('manager_id', $user->id)->pluck('id');
            $data['pendingLeaves'] = LeaveRequest::whereIn('user_id', $subordinateIds)
                ->where('status', 'pending')->count();
            $data['teamSize'] = $subordinateIds->count();
            $data['recentLeaves'] = LeaveRequest::with('user', 'leaveType')
                ->whereIn('user_id', $subordinateIds)
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        } else {
            $data['myLeaves'] = LeaveRequest::where('user_id', $user->id)->count();
            $data['pendingLeaves'] = LeaveRequest::where('user_id', $user->id)->where('status', 'pending')->count();
            $data['approvedLeaves'] = LeaveRequest::where('user_id', $user->id)->where('status', 'approved')->count();
            $data['todayAttendance'] = Attendance::where('user_id', $user->id)->where('date', $today)->first();
        }

        $data['isCheckedIn'] = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->whereNotNull('check_in')
            ->exists();

        $data['isCheckedOut'] = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->whereNotNull('check_out')
            ->exists();

        return view('home', compact('data'));
    }
}
