@extends('layouts.app')

@section('content')
<h2>Appointments</h2>

@if(auth()->user()->role !== 'doctor')
<a href="{{ route('appointments.create') }}" class="btn btn-primary mb-3">Create Appointment</a>
@endif

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Appt ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Cost</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($appointments as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->appointmentid }}</td>
            <td>{{ optional($a->patient)->fullname }}</td>
            <td>{{ optional($a->doctor)->fullname }}</td>
            <td>{{ $a->date }}</td>
            <td>{{ $a->time }}</td>
            <td>{{ $a->cost }}</td>
            <td>{{ $a->payment_status }}</td>
            <td>
                <a href="{{ route('billing.show',$a) }}" class="btn btn-sm btn-secondary">Billing</a>
                @if(auth()->user()->role !== 'doctor')
                <a href="{{ route('appointments.edit',$a) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('appointments.destroy',$a) }}" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
                </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@if($appointments instanceof \Illuminate\Pagination\LengthAwarePaginator)
{{ $appointments->links() }}
@endif
@endsection
