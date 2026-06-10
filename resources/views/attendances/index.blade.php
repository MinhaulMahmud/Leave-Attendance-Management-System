@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1>Attendance Records</h1>
        <p>Track daily check-ins and check-outs</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @php
            $today = \Carbon\Carbon::today();
            $hasCheckedIn = \App\Models\Attendance::where('user_id', auth()->id())->where('date', $today)->whereNotNull('check_in')->exists();
            $hasCheckedOut = \App\Models\Attendance::where('user_id', auth()->id())->where('date', $today)->whereNotNull('check_out')->exists();
        @endphp
        @if (!$hasCheckedIn)
            <form action="{{ route('attendances.check-in') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success d-flex align-items-center gap-2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Check In
                </button>
            </form>
        @elseif (!$hasCheckedOut)
            <form action="{{ route('attendances.check-out') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger d-flex align-items-center gap-2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Check Out
                </button>
            </form>
        @endif
        @hasanyrole('admin|hr')
            <form action="{{ route('attendances.mark-absentees') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-warning d-flex align-items-center gap-2">Mark Absentees</button>
            </form>
        @endhasanyrole
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        @hasanyrole('admin|hr')<th>Employee</th>@endhasanyrole
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        @hasanyrole('admin|hr')<th class="text-end">Actions</th>@endhasanyrole
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                    <tr>
                        @hasanyrole('admin|hr')<td data-label="Employee">{{ $attendance->user->name }}</td>@endhasanyrole
                        <td data-label="Date">{{ $attendance->date->format('M d, Y') }}</td>
                        <td data-label="Check In">
                            @if ($attendance->check_in)
                                <span class="badge bg-light text-dark">{{ $attendance->check_in->format('H:i') }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td data-label="Check Out">
                            @if ($attendance->check_out)
                                <span class="badge bg-light text-dark">{{ $attendance->check_out->format('H:i') }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td data-label="Status">
                            <span class="badge bg-{{ $attendance->status === 'present' ? 'success' : ($attendance->status === 'late' ? 'warning' : ($attendance->status === 'absent' ? 'danger' : ($attendance->status === 'holiday' ? 'info' : 'secondary'))) }}">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                        @hasanyrole('admin|hr')
                        <td data-label="Actions" class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#overrideModal{{ $attendance->id }}">Override</button>
                        </td>
                        @endhasanyrole
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->hasAnyRole(['admin','hr']) ? 6 : 4 }}" class="text-center text-muted py-4">
                            No attendance records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($attendances->hasPages())
    <div class="card-footer bg-transparent border-top">
        {{ $attendances->links() }}
    </div>
    @endif
</div>

@hasanyrole('admin|hr')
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
                    <p class="text-muted mb-3">{{ $attendance->user->name }} — {{ $attendance->date->format('M d, Y') }}</p>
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
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endhasanyrole
@endsection
