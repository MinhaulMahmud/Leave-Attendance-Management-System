@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Notifications</h2>
    <form action="{{ route('notifications.mark-all-read') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-sm btn-primary">Mark All as Read</button>
    </form>
</div>

<div class="card">
    <div class="card-body">
        @forelse ($notifications as $notification)
            <div class="d-flex justify-content-between align-items-center p-3 {{ $loop->first ? '' : 'border-top' }} {{ $notification->read_at ? '' : 'bg-light' }}">
                <div>
                    <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                    <p class="mb-0 text-muted">{{ $notification->data['message'] ?? '' }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                @if (!$notification->read_at)
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary">Mark Read</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted mb-0 text-center">No notifications.</p>
        @endforelse
    </div>
</div>
@endsection