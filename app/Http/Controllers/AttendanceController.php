<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        if ($user->hasAnyRole(['admin', 'hr'])) {
            $attendances = Attendance::with('user')
                ->orderBy('date', 'desc')
                ->paginate(20);
        } else {
            $attendances = Attendance::where('user_id', $user->id)
                ->orderBy('date', 'desc')
                ->paginate(20);
        }

        return view('attendances.index', compact('attendances'));
    }

    public function checkIn()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $existing = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($existing) {
            return back()->withErrors(['error' => 'Already checked in today.']);
        }

        $checkInTime = now();
        $status = 'present';

        // Consider late if after 9:15 AM (configurable)
        $lateThreshold = Carbon::today()->setHour(9)->setMinute(15);
        if ($checkInTime->gt($lateThreshold)) {
            $status = 'late';
        }

        // Check if today is a holiday
        $isHoliday = Holiday::where('date', $today)->orWhere(function ($q) use ($today) {
            $q->where('is_recurring', true)
              ->whereRaw("strftime('%m-%d', date) = ?", [$today->format('m-d')]);
        })->exists();

        if ($isHoliday) {
            $status = 'holiday';
        }

        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'check_in' => $checkInTime,
            'status' => $status,
        ]);

        return redirect()->route('attendances.index')->with('success', 'Checked in successfully.');
    }

    public function checkOut()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->whereNull('check_out')
            ->first();

        if (!$attendance) {
            return back()->withErrors(['error' => 'No active check-in found for today.']);
        }

        $attendance->update(['check_out' => now()]);

        return redirect()->route('attendances.index')->with('success', 'Checked out successfully.');
    }

    public function override(Request $request, Attendance $attendance)
    {
        if (!Auth::user()->hasAnyRole(['admin', 'hr'])) {
            abort(403);
        }

        $data = $request->validate([
            'status' => 'required|in:present,late,absent,half-day,holiday',
            'notes' => 'nullable|string|max:1000',
        ]);

        $attendance->update($data);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated.');
    }

    public function markAbsentees()
    {
        if (!Auth::user()->hasAnyRole(['admin', 'hr'])) {
            abort(403);
        }

        $today = Carbon::today();
        $users = \App\Models\User::all();

        foreach ($users as $user) {
            $existing = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->exists();

            if (!$existing) {
                Attendance::create([
                    'user_id' => $user->id,
                    'date' => $today,
                    'status' => 'absent',
                ]);
            }
        }

        return redirect()->route('attendances.index')->with('success', 'Absentees marked.');
    }
}
