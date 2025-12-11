@extends('layouts.app')

@section('content')
<h2>Add Medicine</h2>

<form method="POST" action="{{ route('pharmacy.store') }}">
@csrf

<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
    <label>SKU</label>
    <input type="text" name="sku" class="form-control">
</div>

<div class="mb-3">
    <label>Stock</label>
    <input type="number" name="stock" class="form-control" value="0">
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" step="0.01" name="price" class="form-control" value="0">
</div>

<button class="btn btn-primary">Save</button>
</form>
@endsection
