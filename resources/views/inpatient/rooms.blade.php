@extends('layouts.app')

@section('content')
<h3>Rooms</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('admit') }}" class="mb-3">
@csrf
<select name="patient_id">
@foreach($patients as $p)
<option value="{{ $p->id }}">{{ $p->fullname }}</option>
@endforeach
</select>

<select name="room_id">
@foreach($rooms as $r)
@if($r->is_available)
<option value="{{ $r->id }}">Room {{ $r->room_number }}</option>
@endif
@endforeach
</select>

<button class="btn btn-primary">Admit</button>
</form>

<table class="table">
<tr>
    <th>#</th><th>Patient</th><th>Room</th><th>Action</th>
</tr>

@foreach($admissions as $a)
<tr>
<td>{{ $a->id }}</td>
<td>{{ $a->patient->fullname }}</td>
<td>{{ $a->room->room_number }}</td>
<td>
<form method="POST" action="{{ route('discharge',$a->id) }}">
@csrf
<button class="btn btn-danger">Discharge</button>
</form>
</td>
</tr>
@endforeach
</table>
@endsection
