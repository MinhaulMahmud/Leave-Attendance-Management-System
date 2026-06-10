@extends('layouts.app')

@section('title', 'Attendance Report')

@section('content')
<div class="page-header">
    <h1>Attendance Report</h1>
    <p>View and filter attendance records</p>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            @hasanyrole('admin|hr')
            <div class="col-md-3">
                <label class="form-label fw-semibold">Employee</label>
                <select name="user_id" class="form-select">
                    <option value="">All Employees</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            @endhasanyrole
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Present</option>
                    <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>Late</option>
                    <option value="absent" {{ request('status') === 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="half-day" {{ request('status') === 'half-day' ? 'selected' : '' }}>Half Day</option>
                    <option value="holiday" {{ request('status') === 'holiday' ? 'selected' : '' }}>Holiday</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="{{ route('reports.attendance') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span>Results</span>
        <span class="badge bg-primary">{{ $attendances->count() }} records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                    <tr>
                        <td data-label="Employee">{{ $attendance->user->name }}</td>
                        <td data-label="Date">{{ $attendance->date->format('M d, Y') }}</td>
                        <td data-label="Check In">{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}</td>
                        <td data-label="Check Out">{{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}</td>
                        <td data-label="Status">
                            <span class="badge bg-{{ $attendance->status === 'present' ? 'success' : ($attendance->status === 'late' ? 'warning' : ($attendance->status === 'absent' ? 'danger' : ($attendance->status === 'holiday' ? 'info' : 'secondary'))) }}">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
