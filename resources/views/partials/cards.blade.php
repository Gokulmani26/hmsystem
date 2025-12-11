<div class="row">
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Total Patients</h5>
        <h2>{{ $patientsCount ?? 0 }}</h2>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Total Doctors</h5>
        <h2>{{ $doctorsCount ?? 0 }}</h2>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Appointments</h5>
        <h2>{{ $appointmentsCount ?? 0 }}</h2>
      </div>
    </div>
  </div>
</div>
