@extends('layouts.app')

@section('content')
<h2>Add Doctor</h2>

<form method="POST" action="{{ route('doctors.store') }}">
@csrf

<div class="mb-3">
    <label>Full name</label>
    <input type="text" name="fullname" class="form-control" required>
</div>

<div class="mb-3">
    <label>Specialization</label>
    <input type="text" name="specialization" class="form-control">
</div>

<button class="btn btn-primary">Save</button>
</form>
@endsection
