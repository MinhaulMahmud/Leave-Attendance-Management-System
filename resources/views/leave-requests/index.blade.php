@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Leave Requests</h2>
    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">Apply for Leave</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    @canany(['admin', 'hr', 'manager'])<th>Employee</th>@endcanany
                    <th>Leave Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leaveRequests as $leave)
                <tr>
                    @canany(['admin', 'hr', 'manager'])<td>{{ $leave->user->name }}</td>@endcanany
                    <td>{{ $leave->leaveType->name }}</td>
                    <td>{{ $leave->from_date->format('M d, Y') }}</td>
                    <td>{{ $leave->to_date->format('M d, Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : ($leave->status === 'cancelled' ? 'secondary' : 'warning')) }}">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </td>
                    <td>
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
                                <button class="btn btn-sm btn-secondary">Cancel</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No leave requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $leaveRequests->links() }}
    </div>
</div>

@foreach ($leaveRequests as $leave)
@if ($leave->status === 'pending' && auth()->user()->can('approve leave'))
<div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('leave-requests.reject', $leave) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Leave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for rejection</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach
@endsection