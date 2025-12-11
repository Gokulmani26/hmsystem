@extends('layouts.app')

@section('content')
<h2>Add Lab Test</h2>

<form method="POST" action="{{ route('lab.store') }}">
@csrf

<div class="mb-3">
    <label>Test Name</label>
    <input type="text" name="test_name" class="form-control" required>
</div>

<div class="mb-3">
    <label>Patient</label>
    <select name="patient_id" class="form-control">
        @foreach($patients as $p)
        <option value="{{ $p->id }}">{{ $p->fullname }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Doctor (optional)</label>
    <select name="doctor_id" class="form-control">
        <option value="">--</option>
        @foreach($doctors as $d)
        <option value="{{ $d->id }}">{{ $d->fullname }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" step="0.01" name="price" class="form-control">
</div>

<button class="btn btn-primary">Save</button>
</form>
@endsection
