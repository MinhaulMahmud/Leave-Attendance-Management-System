@extends('layouts.app')

@section('content')
<div class="row">
    @hasanyrole('admin|hr')
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2>{{ $data['totalUsers'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending Leaves</h5>
                <h2>{{ $data['pendingLeaves'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Today Present</h5>
                <h2>{{ $data['todayPresent'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Today Absent</h5>
                <h2>{{ $data['todayAbsent'] }}</h2>
            </div>
        </div>
    </div>
    @elsehasanyrole('manager')
    <div class="col-md-6 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Team Size</h5>
                <h2>{{ $data['teamSize'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending Approvals</h5>
                <h2>{{ $data['pendingLeaves'] }}</h2>
            </div>
        </div>
    </div>
    @else
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">My Leaves</h5>
                <h2>{{ $data['myLeaves'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending</h5>
                <h2>{{ $data['pendingLeaves'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Approved</h5>
                <h2>{{ $data['approvedLeaves'] }}</h2>
            </div>
        </div>
    </div>
    @endhasanyrole
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">Quick Actions</div>
            <div class="card-body">
                <a href="{{ route('leave-requests.create') }}" class="btn btn-primary mb-2">Apply for Leave</a>
                @if (!$data['isCheckedIn'])
                    <form action="{{ route('attendances.check-in') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success mb-2">Check In</button>
                    </form>
                @elseif (!$data['isCheckedOut'])
                    <form action="{{ route('attendances.check-out') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger mb-2">Check Out</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @hasanyrole('admin|hr|manager')
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">Recent Pending Leaves</div>
            <div class="card-body">
                @if (isset($data['recentLeaves']) && $data['recentLeaves']->count())
                    <ul class="list-group">
                        @foreach ($data['recentLeaves'] as $leave)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $leave->user->name }} - {{ $leave->leaveType->name }}
                                <span class="badge bg-warning">{{ $leave->from_date->format('M d') }} - {{ $leave->to_date->format('M d') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No pending leaves.</p>
                @endif
            </div>
        </div>
    </div>
    @endhasanyrole
</div>
@endsection