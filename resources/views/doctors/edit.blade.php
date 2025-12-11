@extends('layouts.app')

@section('content')
<h2>Edit Doctor</h2>

<form method="POST" action="{{ route('doctors.update',$doctor) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Full name</label>
    <input type="text" name="fullname" class="form-control" value="{{ $doctor->fullname }}" required>
</div>

<div class="mb-3">
    <label>Specialization</label>
    <input type="text" name="specialization" class="form-control" value="{{ $doctor->specialization }}">
</div>

<button class="btn btn-primary">Update</button>
</form>
@endsection
