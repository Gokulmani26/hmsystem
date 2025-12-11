@extends('layouts.app')

@section('content')
<h2>Doctors</h2>

<a href="{{ route('doctors.create') }}" class="btn btn-primary mb-3">Add Doctor</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Doctor ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($doctors as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->doctorid }}</td>
            <td>{{ $d->fullname }}</td>
            <td>{{ $d->specialization }}</td>
            <td>
                <a href="{{ route('doctors.edit',$d) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('doctors.destroy',$d) }}" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $doctors->links() }}
@endsection
