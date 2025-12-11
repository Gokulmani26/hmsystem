@extends('layouts.app')

@section('content')
<h2>Add Patient</h2>

<form method="POST" action="{{ route('patients.store') }}">
@csrf

<div class="mb-3">
    <label>Full name</label>
    <input type="text" name="fullname" class="form-control" required>
</div>

<div class="mb-3">
    <label>Age</label>
    <input type="number" name="age" class="form-control">
</div>

<div class="mb-3">
    <label>Gender</label>
    <select name="gender" class="form-control">
        <option value="">--</option>
        <option>Male</option>
        <option>Female</option>
    </select>
</div>

<div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control">
</div>

<button class="btn btn-primary">Save</button>
</form>
@endsection
