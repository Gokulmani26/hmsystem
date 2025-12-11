<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // ADMIN & RECEPTIONIST see all
        if (auth()->user()->role !== 'doctor') {
            $appointments = Appointment::with(['patient', 'doctor'])
                ->orderBy('date', 'desc')
                ->paginate(20);
        } else {
            // Doctor -> only his appointments by doctor.user_id
            $doctor = Doctor::where('user_id', auth()->id())->first();

            if (!$doctor) {
                $appointments = collect(); // no mapping, no crash
            } else {
                $appointments = Appointment::where('doctor_id', $doctor->id)
                    ->with(['patient','doctor'])
                    ->orderBy('date','desc')
                    ->paginate(20);
            }
        }

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('fullname')->get();
        $doctors  = Doctor::orderBy('fullname')->get();

        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'doctor_id'  => 'required',
            'date'       => 'required'
        ]);

        Appointment::create([
            'appointmentid'   => 'APT' . time(),
            'patient_id'      => $request->patient_id,
            'doctor_id'       => $request->doctor_id,
            'date'            => $request->date,
            'time'            => $request->time,
            'cost'            => $request->cost ?? 0,
            'payment_status'  => 'pending',
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment created successfully.');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::all();
        $doctors  = Doctor::all();

        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($request->only([
            'patient_id',
            'doctor_id',
            'date',
            'time',
            'cost',
            'payment_status'
        ]));

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted.');
    }
}
