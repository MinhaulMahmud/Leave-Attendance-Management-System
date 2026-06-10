@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Attendance Records</h2>
    <div>
        @php
            $today = \Carbon\Carbon::today();
            $hasCheckedIn = \App\Models\Attendance::where('user_id', auth()->id())->where('date', $today)->whereNotNull('check_in')->exists();
            $hasCheckedOut = \App\Models\Attendance::where('user_id', auth()->id())->where('date', $today)->whereNotNull('check_out')->exists();
        @endphp
        @if (!$hasCheckedIn)
            <form action="{{ route('attendances.check-in') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success">Check In</button>
            </form>
        @elseif (!$hasCheckedOut)
            <form action="{{ route('attendances.check-out') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">Check Out</button>
            </form>
        @endif
        @canany(['admin', 'hr'])
            <form action="{{ route('attendances.mark-absentees') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-warning">Mark Absentees</button>
            </form>
        @endcanany
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    @canany(['admin', 'hr'])<th>Employee</th>@endcanany
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                    @canany(['admin', 'hr'])<th>Actions</th>@endcanany
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $attendance)
                <tr>
                    @canany(['admin', 'hr'])<td>{{ $attendance->user->name }}</td>@endcanany
                    <td>{{ $attendance->date->format('M d, Y') }}</td>
                    <td>{{ $attendance->check_in ? $attendance->check_in->format('H:i:s') : '-' }}</td>
                    <td>{{ $attendance->check_out ? $attendance->check_out->format('H:i:s') : '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $attendance->status === 'present' ? 'success' : ($attendance->status === 'late' ? 'warning' : ($attendance->status === 'absent' ? 'danger' : ($attendance->status === 'holiday' ? 'info' : 'secondary'))) }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>
                    @canany(['admin', 'hr'])
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#overrideModal{{ $attendance->id }}">Override</button>
                    </td>
                    @endcanany
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $attendances->links() }}
    </div>
</div>

@canany(['admin', 'hr'])
@foreach ($attendances as $attendance)
<div class="modal fade" id="overrideModal{{ $attendance->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('attendances.override', $attendance) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Override Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="present" {{ $attendance->status === 'present' ? 'selected' : '' }}>Present</option>
                            <option value="late" {{ $attendance->status === 'late' ? 'selected' : '' }}>Late</option>
                            <option value="absent" {{ $attendance->status === 'absent' ? 'selected' : '' }}>Absent</option>
                            <option value="half-day" {{ $attendance->status === 'half-day' ? 'selected' : '' }}>Half Day</option>
                            <option value="holiday" {{ $attendance->status === 'holiday' ? 'selected' : '' }}>Holiday</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ $attendance->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endcanany
@endsection