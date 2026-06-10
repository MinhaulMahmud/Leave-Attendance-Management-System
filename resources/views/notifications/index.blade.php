@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1>Notifications</h1>
        <p>Stay updated with your latest alerts</p>
    </div>
    <form action="{{ route('notifications.mark-all-read') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-primary d-flex align-items-center gap-2">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 9 7 14 15 4"/><polyline points="1 17 7 22 15 12"/></svg>
            Mark All Read
        </button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        @forelse ($notifications as $notification)
            <div class="d-flex justify-content-between align-items-start gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }} {{ $notification->read_at ? '' : 'bg-light' }}">
                <div class="flex-grow-1 min-w-0">
                    <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                    <p class="mb-0 text-muted text-truncate">{{ $notification->data['message'] ?? '' }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                @if (!$notification->read_at)
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary rounded-pill">Mark Read</button>
                    </form>
                @else
                    <span class="badge bg-light text-muted flex-shrink-0">Read</span>
                @endif
            </div>
        @empty
            <div class="p-5 text-center text-muted">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3 opacity-50">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <p class="mb-0">No notifications yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
