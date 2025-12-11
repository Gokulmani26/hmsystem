@extends('layouts.app')

@section('content')
<h2>Create Appointment</h2>

<form method="POST" action="{{ route('appointments.store') }}">
@csrf

<div class="mb-3">
    <label>Patient</label>
    <select name="patient_id" class="form-control" required>
        @foreach($patients as $p)
        <option value="{{ $p->id }}">{{ $p->fullname }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Doctor</label>
    <select name="doctor_id" class="form-control" required>
        @foreach($doctors as $d)
        <option value="{{ $d->id }}">{{ $d->fullname }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date" class="form-control" required>
</div>

<div class="mb-3">
    <label>Time</label>
    <input type="time" name="time" class="form-control">
</div>

<div class="mb-3">
    <label>Cost</label>
    <input type="number" step="0.01" name="cost" class="form-control">
</div>

<button class="btn btn-primary">Save</button>
</form>
@endsection
