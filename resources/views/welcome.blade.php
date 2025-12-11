@extends('layouts.app')
@section('content')
<div class="p-4 bg-white rounded shadow-sm">
    <h1>Welcome to HMSYSTEM</h1>
    <p>Use the sidebar to manage patients, doctors, and appointments.</p>
    @auth
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
    @endauth
</div>
@endsection
