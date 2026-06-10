@extends('layouts.app')

@section('title', 'Apply for Leave')

@section('content')
<div class="page-header">
    <h1>Apply for Leave</h1>
    <p>Submit a new leave request</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('leave-requests.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Leave Type</label>
                        <select name="leave_type_id" class="form-select" required>
                            <option value="">Select leave type…</option>
                            @foreach ($leaveTypes as $type)
                                <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->days_allowed }} days{{ $type->is_paid ? ', Paid' : ', Unpaid' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ old('from_date') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ old('to_date') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Reason</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Optional reason for your leave…">{{ old('reason') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-5">Submit Request</button>
                        <a href="{{ route('leave-requests.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
