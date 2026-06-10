<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin,hr,manager');
    }

    public function leaveReport(Request $request)
    {
        $query = LeaveRequest::with('user', 'leaveType');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from_date')) {
            $query->where('from_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('to_date', '<=', $request->to_date);
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->get();
        $users = User::all();

        return view('reports.leave', compact('leaveRequests', 'users'));
    }

    public function attendanceReport(Request $request)
    {
        $query = Attendance::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from_date')) {
            $query->where('date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('date', '<=', $request->to_date);
        }

        $attendances = $query->orderBy('date', 'desc')->get();
        $users = User::all();

        return view('reports.attendance', compact('attendances', 'users'));
    }
}
