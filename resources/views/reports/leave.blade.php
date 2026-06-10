@extends('layouts.app')

@section('title', 'Leave Report')

@section('content')
<div class="page-header">
    <h1>Leave Report</h1>
    <p>View and filter leave records across the organization</p>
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
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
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
                <a href="{{ route('reports.leave') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span>Results</span>
        <span class="badge bg-primary">{{ $leaveRequests->count() }} records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                        <th>Applied On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaveRequests as $leave)
                    <tr>
                        <td data-label="Employee">{{ $leave->user->name }}</td>
                        <td data-label="Leave Type">{{ $leave->leaveType->name }}</td>
                        <td data-label="From">{{ $leave->from_date->format('M d, Y') }}</td>
                        <td data-label="To">{{ $leave->to_date->format('M d, Y') }}</td>
                        <td data-label="Status">
                            <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : ($leave->status === 'cancelled' ? 'secondary' : 'warning')) }}">
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td data-label="Applied">{{ $leave->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
