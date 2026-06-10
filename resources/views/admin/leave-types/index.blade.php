@extends('layouts.app')

@section('title', 'Leave Types')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1>Leave Types</h1>
        <p>Configure leave categories and allowances</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createModal">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Leave Type
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Days Allowed</th>
                        <th>Paid</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leaveTypes as $type)
                    <tr>
                        <td data-label="Name"><strong>{{ $type->name }}</strong></td>
                        <td data-label="Days Allowed">{{ $type->days_allowed }}</td>
                        <td data-label="Paid">
                            @if ($type->is_paid)
                                <span class="badge bg-success">Paid</span>
                            @else
                                <span class="badge bg-secondary">Unpaid</span>
                            @endif
                        </td>
                        <td data-label="Actions" class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $type->id }}">Edit</button>
                            <form action="{{ route('admin.leave-types.destroy', $type) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this leave type?')">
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
        <form action="{{ route('admin.leave-types.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Leave Type</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Days Allowed</label>
                        <input type="number" name="days_allowed" class="form-control" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_paid" class="form-check-input" value="1" checked id="createPaid">
                        <label class="form-check-label" for="createPaid">Paid Leave</label>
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

@foreach ($leaveTypes as $type)
<div class="modal fade" id="editModal{{ $type->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.leave-types.update', $type) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Edit Leave Type</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $type->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Days Allowed</label>
                        <input type="number" name="days_allowed" class="form-control" value="{{ $type->days_allowed }}" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_paid" class="form-check-input" value="1" {{ $type->is_paid ? 'checked' : '' }} id="editPaid{{ $type->id }}">
                        <label class="form-check-label" for="editPaid{{ $type->id }}">Paid Leave</label>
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
