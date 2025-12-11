<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist,doctor']);
    }

    public function index()
    {
        $tests = LabTest::with(['patient','doctor'])->paginate(20);
        return view('lab.index', compact('tests'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors  = Doctor::all();
        return view('lab.create', compact('patients','doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'test_name' => 'required',
            'patient_id'=> 'required',
        ]);

        LabTest::create($request->only([
            'test_name','price','patient_id','doctor_id'
        ]));

        return redirect()->route('lab.index')->with('success','Lab test created.');
    }

    public function uploadResults(Request $request, LabTest $lab)
    {
        $request->validate(['results'=>'required']);

        $lab->results = $request->results;
        $lab->status  = 'completed';
        $lab->save();

        return back()->with('success','Results updated.');
    }
}
