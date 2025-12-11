<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HMSYSTEM - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body { background:#f5f7fa; }
    .sidebar { min-width:220px; max-width:260px; background:#0b2b40; color:#fff; height:100vh; position:fixed; }
    .sidebar a { color:#cfe8ff; text-decoration:none; display:block; padding:12px 18px; }
    .sidebar a.active, .sidebar a:hover { background:#093244; color:#fff; }
    .content { margin-left:260px; padding:24px; }
    .topbar { height:64px; background:#fff; display:flex; align-items:center; padding:0 20px; box-shadow:0 1px 4px rgba(0,0,0,0.05); }
    </style>
</head>

<body>

<div class="d-flex">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="p-3">
      <h4>HMSYSTEM</h4>
      <p class="text-muted">Admin Panel</p>
    </div>

    <nav class="mt-3">

      <a href="{{ url('/dashboard') }}">Dashboard</a>

      <a href="{{ route('patients.index') }}">Patients</a>

      <a href="{{ route('doctors.index') }}">Doctors</a>

      <a href="{{ route('appointments.index') }}">Appointments</a>

      <!-- ✅ NEW: Rooms / In-Patients -->
      <a href="{{ route('rooms.index') }}">Rooms / In-Patients</a>

      <!-- ✅ NEW: Laboratory -->
      <a href="{{ route('lab.index') }}">Laboratory Tests</a>

      <!-- ✅ NEW: Pharmacy -->
      <a href="{{ route('pharmacy.index') }}">Pharmacy</a>

      <!-- ✅ NEW: Billing Export -->
      <a href="{{ route('export.billing') }}">Billing Export</a>

      <!-- ✅ NEW: Export Menu -->
      <a href="{{ route('export.patients') }}">Export Patients CSV</a>
      <a href="{{ route('export.appointments') }}">Export Appointments CSV</a>

    </nav>
  </div>


  <!-- CONTENT AREA -->
  <div class="content flex-fill">

    <div class="topbar d-flex justify-content-between">
      <div><strong>HMSYSTEM</strong></div>

      <div>
        @auth
          <span class="me-3">{{ auth()->user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="btn btn-sm btn-outline-danger">Logout</button>
          </form>
        @else
          <a class="btn btn-sm btn-outline-primary me-2" href="{{ route('login') }}">Login</a>
          <a class="btn btn-sm btn-outline-success" href="{{ route('register') }}">Register</a>
        @endauth
      </div>
    </div>

    <div class="container-fluid mt-4">
      @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @yield('content')
    </div>

  </div>
</div>

</body>
</html>
