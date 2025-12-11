@extends('layouts.app')
@section('content')
<h3>Appointment Details</h3>
<p><strong>Patient:</strong> {{ $appointment->patient->fullname }}</p>
<p><strong>Doctor:</strong> {{ $appointment->doctor->fullname }}</p>
<p><strong>Date:</strong> {{ $appointment->date }} {{ $appointment->time }}</p>
<p><strong>Cost:</strong> {{ $appointment->cost }}</p>
<p><strong>Status:</strong> {{ $appointment->payment_status }}</p>
@endsection
