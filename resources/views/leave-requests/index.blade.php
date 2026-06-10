@extends('layouts.app')

@section('title', 'Leave Requests')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1>Leave Requests</h1>
        <p>Manage and track all leave applications</p>
    </div>
    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Apply for Leave
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        @hasanyrole('admin|hr|manager')<th>Employee</th>@endhasanyrole
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaveRequests as $leave)
                    <tr>
                        @hasanyrole('admin|hr|manager')<td data-label="Employee">{{ $leave->user->name }}</td>@endhasanyrole
                        <td data-label="Leave Type">{{ $leave->leaveType->name }}</td>
                        <td data-label="From">{{ $leave->from_date->format('M d, Y') }}</td>
                        <td data-label="To">{{ $leave->to_date->format('M d, Y') }}</td>
                        <td data-label="Status">
                            <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : ($leave->status === 'cancelled' ? 'secondary' : 'warning')) }}">
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td data-label="Actions" class="text-end">
                            @can('approve leave')
                                @if ($leave->status === 'pending')
                                    <form action="{{ route('leave-requests.approve', $leave) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">Reject</button>
                                @endif
                            @endcan
                            @if ($leave->user_id === auth()->id() && in_array($leave->status, ['pending', 'approved']))
                                <form action="{{ route('leave-requests.cancel', $leave) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">Cancel</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->hasAnyRole(['admin','hr','manager']) ? 6 : 5 }}" class="text-center text-muted py-4">
                            No leave requests found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($leaveRequests->hasPages())
    <div class="card-footer bg-transparent border-top">
        {{ $leaveRequests->links() }}
    </div>
    @endif
</div>

@can('approve leave')
@foreach ($leaveRequests as $leave)
@if ($leave->status === 'pending')
<div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('leave-requests.reject', $leave) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Leave Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Rejecting leave for <strong>{{ $leave->user->name }}</strong> ({{ $leave->leaveType->name }}, {{ $leave->from_date->format('M d') }} – {{ $leave->to_date->format('M d') }})</p>
                    <div class="mb-3">
                        <label class="form-label">Reason for rejection</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Leave</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach
@endcan
@endsection
