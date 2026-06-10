@extends('layouts.app')

@section('title', 'Holidays')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1>Holidays</h1>
        <p>Manage company holidays and observances</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createModal">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Holiday
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Recurring</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($holidays as $holiday)
                    <tr>
                        <td data-label="Name"><strong>{{ $holiday->name }}</strong></td>
                        <td data-label="Date">{{ $holiday->date->format('M d, Y') }}</td>
                        <td data-label="Recurring">
                            @if ($holiday->is_recurring)
                                <span class="badge bg-info">Every year</span>
                            @else
                                <span class="badge bg-secondary">Once</span>
                            @endif
                        </td>
                        <td data-label="Actions" class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $holiday->id }}">Edit</button>
                            <form action="{{ route('admin.holidays.destroy', $holiday) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this holiday?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.holidays.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Holiday</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_recurring" class="form-check-input" value="1" id="createRecurring">
                        <label class="form-check-label" for="createRecurring">Recurring every year</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

@foreach ($holidays as $holiday)
<div class="modal fade" id="editModal{{ $holiday->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.holidays.update', $holiday) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Edit Holiday</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $holiday->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ $holiday->date->format('Y-m-d') }}" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_recurring" class="form-check-input" value="1" {{ $holiday->is_recurring ? 'checked' : '' }} id="editRecurring{{ $holiday->id }}">
                        <label class="form-check-label" for="editRecurring{{ $holiday->id }}">Recurring every year</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
