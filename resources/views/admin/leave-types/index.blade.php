@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Leave Types</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add Leave Type</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Days Allowed</th>
                    <th>Paid</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaveTypes as $type)
                <tr>
                    <td>{{ $type->name }}</td>
                    <td>{{ $type->days_allowed }}</td>
                    <td>{{ $type->is_paid ? 'Yes' : 'No' }}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $type->id }}">Edit</button>
                        <form action="{{ route('admin.leave-types.destroy', $type) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this leave type?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.leave-types.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Add Leave Type</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Days Allowed</label>
                        <input type="number" name="days_allowed" class="form-control" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_paid" class="form-check-input" value="1" checked>
                        <label class="form-check-label">Paid Leave</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                <div class="modal-header"><h5>Edit Leave Type</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $type->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Days Allowed</label>
                        <input type="number" name="days_allowed" class="form-control" value="{{ $type->days_allowed }}" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_paid" class="form-check-input" value="1" {{ $type->is_paid ? 'checked' : '' }}>
                        <label class="form-check-label">Paid Leave</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection