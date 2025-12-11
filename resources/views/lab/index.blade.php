@extends('layouts.app')

@section('content')
<h2>Lab Tests</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('lab.create') }}" class="btn btn-primary mb-3">Add Test</a>

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Test</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($tests as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->test_name }}</td>
            <td>{{ optional($t->patient)->fullname }}</td>
            <td>{{ optional($t->doctor)->fullname }}</td>
            <td>{{ $t->status }}</td>
            <td>
                @if($t->status == 'pending')
                <form method="POST" action="{{ route('lab.results',$t) }}">
                    @csrf
                    <textarea name="results" class="form-control" placeholder="Enter results"></textarea>
                    <button class="btn btn-sm btn-success mt-1">Save Results</button>
                </form>
                @else
                    <button class="btn btn-sm btn-secondary" disabled>Completed</button>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $tests->links() }}
@endsection
