@extends('layouts.app')

@section('content')
<h2>Edit Patient</h2>

<form method="POST" action="{{ route('patients.update',$patient) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Full name</label>
    <input type="text" name="fullname" class="form-control" value="{{ $patient->fullname }}" required>
</div>

<div class="mb-3">
    <label>Age</label>
    <input type="number" name="age" class="form-control" value="{{ $patient->age }}">
</div>

<div class="mb-3">
    <label>Gender</label>
    <select name="gender" class="form-control">
        <option value="">--</option>
        <option {{ $patient->gender=='Male' ? 'selected' : '' }}>Male</option>
        <option {{ $patient->gender=='Female' ? 'selected' : '' }}>Female</option>
    </select>
</div>

<div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ $patient->phone }}">
</div>

<button class="btn btn-primary">Update</button>
</form>
@endsection
