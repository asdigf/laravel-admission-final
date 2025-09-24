@extends('layouts.app')

@section('content')
<h2>Create Application</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('applications.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Applicant Name</label>
        <input type="text" name="applicant_name" class="form-control" value="{{ old('applicant_name') }}">
    </div>
    <div class="mb-3">
        <label>Programme</label>
        <input type="text" name="programme" class="form-control" value="{{ old('programme') }}">
    </div>
    <div class="mb-3">
        <label>Intake</label>
        <input type="text" name="intake" class="form-control" value="{{ old('intake') }}">
    </div>
    <div class="mb-3">
        <label>Payment Status</label>
        <select name="payment_status" class="form-select">
            <option value="unpaid" {{ old('payment_status')=='unpaid'?'selected':'' }}>Unpaid</option>
            <option value="partial" {{ old('payment_status')=='partial'?'selected':'' }}>Partial</option>
            <option value="paid" {{ old('payment_status')=='paid'?'selected':'' }}>Paid</option>
        </select>
    </div>
    <button class="btn btn-success" type="submit">Create</button>
    <a href="{{ route('applications.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
