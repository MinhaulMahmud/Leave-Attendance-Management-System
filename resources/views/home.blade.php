@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ Auth::user()->name }}</h1>
    <p>{{ now()->format('l, F j, Y') }}</p>
</div>

<div class="row g-4 mb-4">
    @hasanyrole('admin|hr')
    <div class="col-6 col-xl-3">
        <div class="card p-3" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Total Users</p>
                    <h2 class="fw-bold mb-0" style="color:#4338ca;font-size:2rem;">{{ $data['totalUsers'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#c7d2fe;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4338ca" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3" style="background: linear-gradient(135deg, #fefce8, #fef9c3);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Pending Leaves</p>
                    <h2 class="fw-bold mb-0" style="color:#a16207;font-size:2rem;">{{ $data['pendingLeaves'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#fde68a;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a16207" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3" style="background: linear-gradient(135deg, #ecfdf5, #d1fae5);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Today Present</p>
                    <h2 class="fw-bold mb-0" style="color:#15803d;font-size:2rem;">{{ $data['todayPresent'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#86efac;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card p-3" style="background: linear-gradient(135deg, #fef2f2, #fecaca);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Today Absent</p>
                    <h2 class="fw-bold mb-0" style="color:#dc2626;font-size:2rem;">{{ $data['todayAbsent'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#fca5a5;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    @elsehasanyrole('manager')
    <div class="col-6">
        <div class="card p-3" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Team Size</p>
                    <h2 class="fw-bold mb-0" style="color:#4338ca;font-size:2rem;">{{ $data['teamSize'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#c7d2fe;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4338ca" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card p-3" style="background: linear-gradient(135deg, #fefce8, #fef9c3);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Pending Approvals</p>
                    <h2 class="fw-bold mb-0" style="color:#a16207;font-size:2rem;">{{ $data['pendingLeaves'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#fde68a;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a16207" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="col-4">
        <div class="card p-3" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">My Leaves</p>
                    <h2 class="fw-bold mb-0" style="color:#4338ca;font-size:2rem;">{{ $data['myLeaves'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#c7d2fe;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4338ca" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card p-3" style="background: linear-gradient(135deg, #fefce8, #fef9c3);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Pending</p>
                    <h2 class="fw-bold mb-0" style="color:#a16207;font-size:2rem;">{{ $data['pendingLeaves'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#fde68a;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a16207" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card p-3" style="background: linear-gradient(135deg, #ecfdf5, #d1fae5);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted fw-semibold mb-1" style="font-size:0.75rem;letter-spacing:0.03em;text-transform:uppercase;">Approved</p>
                    <h2 class="fw-bold mb-0" style="color:#15803d;font-size:2rem;">{{ $data['approvedLeaves'] }}</h2>
                </div>
                <div class="rounded-3 p-3" style="background:#86efac;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endhasanyrole
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <span>⚡ Quick Actions</span>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 py-3" style="border-radius:12px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                        Apply for Leave
                    </a>
                    @if (!$data['isCheckedIn'])
                        <form action="{{ route('attendances.check-in') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success d-flex align-items-center justify-content-center gap-2 py-3 w-100" style="border-radius:12px;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                Check In
                            </button>
                        </form>
                    @elseif (!$data['isCheckedOut'])
                        <form action="{{ route('attendances.check-out') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger d-flex align-items-center justify-content-center gap-2 py-3 w-100" style="border-radius:12px;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Check Out
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success mb-0 text-center py-3 rounded-4" style="border-radius:12px;">
                            <strong>✅ You're all done for today</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @hasanyrole('admin|hr|manager')
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <span>📌 Recent Pending Leaves</span>
                @if (isset($data['recentLeaves']) && $data['recentLeaves']->count())
                    <span class="badge bg-warning ms-auto">{{ $data['recentLeaves']->count() }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                @if (isset($data['recentLeaves']) && $data['recentLeaves']->count())
                    @foreach ($data['recentLeaves'] as $leave)
                        <div class="d-flex justify-content-between align-items-center px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <strong>{{ $leave->user->name }}</strong>
                                <div><small class="text-muted">{{ $leave->leaveType->name }}</small></div>
                            </div>
                            <span class="badge bg-warning rounded-pill px-3 py-2">
                                {{ $leave->from_date->format('M d') }} – {{ $leave->to_date->format('M d') }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="p-4 text-center text-muted">No pending leaves to review.</div>
                @endif
            </div>
            @if (isset($data['recentLeaves']) && $data['recentLeaves']->count())
            <div class="card-footer bg-transparent border-top text-end py-3">
                <a href="{{ route('leave-requests.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">View All →</a>
            </div>
            @endif
        </div>
    </div>
    @endhasanyrole
</div>
@endsection
