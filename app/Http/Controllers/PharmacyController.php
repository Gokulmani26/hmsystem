<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\IssuedMedicine;
use App\Models\Patient;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist']);
    }

    public function index()
    {
        $medicines = Medicine::paginate(20);
        $patients  = Patient::all();
        return view('pharmacy.index', compact('medicines','patients'));
    }

    public function create()
    {
        return view('pharmacy.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);

        Medicine::create($request->only(['name','sku','stock','price']));

        return redirect()->route('pharmacy.index')->with('success','Medicine added.');
    }

    public function issue(Request $request)
    {
        $request->validate([
            'medicine_id' => 'required',
            'patient_id'  => 'required',
            'quantity'    => 'required|integer|min:1',
        ]);

        $med = Medicine::findOrFail($request->medicine_id);

        if ($med->stock < $request->quantity) {
            return back()->with('error','Not enough stock.');
        }

        $med->stock -= $request->quantity;
        $med->save();

        IssuedMedicine::create([
            'medicine_id' => $med->id,
            'patient_id'  => $request->patient_id,
            'quantity'    => $request->quantity,
            'issued_by'   => auth()->id(),
            'cost'        => $med->price * $request->quantity,
        ]);

        return back()->with('success','Medicine issued.');
    }
}
