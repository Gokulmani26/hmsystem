@extends('layouts.app')

@section('content')
<h2>Pharmacy - Medicines</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<a href="{{ route('pharmacy.create') }}" class="btn btn-primary mb-3">Add Medicine</a>

<h4>Issue Medicine</h4>
<form method="POST" action="{{ route('pharmacy.issue') }}" class="mb-4">
@csrf
<div class="row">
    <div class="col-md-4">
        <label>Patient</label>
        <select name="patient_id" class="form-control">
            @foreach($patients as $p)
            <option value="{{ $p->id }}">{{ $p->fullname }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label>Medicine</label>
        <select name="medicine_id" class="form-control">
            @foreach($medicines as $m)
            <option value="{{ $m->id }}">{{ $m->name }} (Stock: {{ $m->stock }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" value="1" min="1">
    </div>
</div>
<button class="btn btn-success mt-2">Issue</button>
</form>

<h4>Medicine List</h4>
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Stock</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
    @foreach($medicines as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->name }}</td>
            <td>{{ $m->sku }}</td>
            <td>{{ $m->stock }}</td>
            <td>{{ $m->price }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $medicines->links() }}
@endsection
