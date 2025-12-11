<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist']);
    }

    public function index()
    {
        $patients = Patient::orderBy('id', 'desc')->paginate(15);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
        ]);

        Patient::create([
            'patientid' => 'P'.time(),
            'fullname' => $request->fullname,
            'age'      => $request->age,
            'gender'   => $request->gender,
            'phone'    => $request->phone,
        ]);

        return redirect()->route('patients.index')->with('success','Patient added.');
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
        ]);

        $patient->update($request->only(['fullname','age','gender','phone']));

        return redirect()->route('patients.index')->with('success','Patient updated.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success','Patient deleted.');
    }
}
