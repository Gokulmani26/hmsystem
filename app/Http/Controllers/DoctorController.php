<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist']);
    }

    public function index()
    {
        $doctors = Doctor::orderBy('id','desc')->paginate(15);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
        ]);

        Doctor::create([
            'doctorid'       => 'D'.time(),
            'fullname'       => $request->fullname,
            'specialization' => $request->specialization,
            'user_id'        => $request->user_id, // optional mapping
        ]);

        return redirect()->route('doctors.index')->with('success','Doctor added.');
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->update($request->only(['fullname','specialization','user_id']));

        return redirect()->route('doctors.index')->with('success','Doctor updated.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success','Doctor deleted.');
    }
}
