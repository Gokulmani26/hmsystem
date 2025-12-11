@extends('layouts.app')
@section('content')
<h3>Edit Appointment</h3>
<form method="POST" action="{{ route('appointments.update',$appointment) }}">@csrf @method('PUT')
  <div class="mb-3"><label>Patient</label><select name="patient_id" class="form-control" required>@foreach($patients as $p)<option value="{{ $p->id }}" @if($appointment->patient_id==$p->id) selected @endif>{{ $p->fullname }}</option>@endforeach</select></div>
  <div class="mb-3"><label>Doctor</label><select name="doctor_id" class="form-control" required>@foreach($doctors as $d)<option value="{{ $d->id }}" @if($appointment->doctor_id==$d->id) selected @endif>{{ $d->fullname }}</option>@endforeach</select></div>
  <div class="mb-3"><label>Date</label><input type="date" name="date" class="form-control" value="{{ $appointment->date }}" required></div>
  <div class="mb-3"><label>Time</label><input type="time" name="time" class="form-control" value="{{ $appointment->time }}"></div>
  <div class="mb-3"><label>Cost</label><input name="cost" class="form-control" type="number" step="0.01" value="{{ $appointment->cost }}"></div>
  <div class="mb-3"><label>Payment Status</label><select name="payment_status" class="form-control"><option value="pending" @if($appointment->payment_status=='pending') selected @endif>Pending</option><option value="paid" @if($appointment->payment_status=='paid') selected @endif>Paid</option></select></div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
