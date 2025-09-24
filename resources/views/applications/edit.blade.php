@extends('layouts.app')

@section('content')
<h2>Edit Application</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('applications.update', $application->application_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Applicant Name</label>
        <input type="text" name="applicant_name" class="form-control" value="{{ old('applicant_name', $application->applicant_name) }}">
    </div>
    <div class="mb-3">
        <label>Programme</label>
        <input type="text" name="programme" class="form-control" value="{{ old('programme', $application->programme) }}">
    </div>
    <div class="mb-3">
        <label>Intake</label>
        <input type="text" name="intake" class="form-control" value="{{ old('intake', $application->intake) }}">
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="Submitted" {{ old('status', $application->status)=='Submitted'?'selected':'' }}>Submitted</option>
            <option value="Accepted" {{ old('status', $application->status)=='Accepted'?'selected':'' }}>Accepted</option>
            <option value="Rejected" {{ old('status', $application->status)=='Rejected'?'selected':'' }}>Rejected</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Payment Status</label>
        <select name="payment_status" class="form-select">
            <option value="unpaid" {{ old('payment_status', $application->payment_status)=='unpaid'?'selected':'' }}>Unpaid</option>
            <option value="partial" {{ old('payment_status', $application->payment_status)=='partial'?'selected':'' }}>Partial</option>
            <option value="paid" {{ old('payment_status', $application->payment_status)=='paid'?'selected':'' }}>Paid</option>
        </select>
    </div>
    <button class="btn btn-success" type="submit">Update</button>
    <a href="{{ route('applications.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
