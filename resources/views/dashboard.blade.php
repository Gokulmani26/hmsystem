@extends('layouts.app')
@section('content')
<h3>Dashboard</h3>
@include('partials.cards', ['patientsCount'=>\App\Models\Patient::count(), 'doctorsCount'=>\App\Models\Doctor::count(), 'appointmentsCount'=>\App\Models\Appointment::count()])
@endsection
