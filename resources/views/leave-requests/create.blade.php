@extends('layouts.app')

@section('content')
<h2 class="mb-4">Apply for Leave</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('leave-requests.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Leave Type</label>
                <select name="leave_type_id" class="form-select" required>
                    <option value="">Select Leave Type</option>
                    @foreach ($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }} ({{ $type->days_allowed }} days{{ $type->is_paid ? ', Paid' : ', Unpaid' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ old('from_date') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ old('to_date') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control" rows="3">{{ old('reason') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Request</button>
            <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection