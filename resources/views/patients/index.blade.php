@extends('layouts.app')

@section('content')
<h2>Patients</h2>

<a href="{{ route('patients.create') }}" class="btn btn-primary mb-3">Add Patient</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($patients as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->patientid }}</td>
            <td>{{ $p->fullname }}</td>
            <td>{{ $p->age }}</td>
            <td>{{ $p->gender }}</td>
            <td>{{ $p->phone }}</td>
            <td>
                <a href="{{ route('patients.edit',$p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('patients.destroy',$p) }}" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $patients->links() }}
@endsection
