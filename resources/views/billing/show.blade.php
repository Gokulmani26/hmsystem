@extends('layouts.app')

@section('content')
<h2>Billing for Appointment {{ $appointment->appointmentid }}</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<ul>
    <li>Patient: {{ optional($appointment->patient)->fullname }}</li>
    <li>Doctor: {{ optional($appointment->doctor)->fullname }}</li>
    <li>Date: {{ $appointment->date }}</li>
    <li>Time: {{ $appointment->time }}</li>
    <li>Cost: {{ $appointment->cost }}</li>
    <li>Status: {{ $appointment->payment_status }}</li>
</ul>

<form method="POST" action="{{ route('billing.pay',$appointment) }}">
@csrf
<div class="mb-3">
    <label>Update Cost (optional)</label>
    <input type="number" step="0.01" name="cost" class="form-control" value="{{ $appointment->cost }}">
</div>
<button class="btn btn-success">Mark as Paid</button>
</form>
@endsection
