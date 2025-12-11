<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Admission;
use App\Models\Patient;
use Illuminate\Http\Request;

class InpatientController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist']);
    }

    public function rooms()
    {
        $rooms = Room::all();
        $patients = Patient::all();
        $admissions = Admission::with(['patient','room'])
            ->whereNull('discharged_at')
            ->get();

        return view('inpatient.rooms', compact('rooms','patients','admissions'));
    }

    public function admit(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'room_id'    => 'required',
        ]);

        $room = Room::findOrFail($request->room_id);

        if (!$room->is_available) {
            return back();
        }

        $room->update(['is_available' => 0]);

        Admission::create([
            'patient_id' => $request->patient_id,
            'room_id'    => $room->id,
            'admitted_at'=> now(),
        ]);

        return back();
    }

    public function discharge(Admission $admission)
    {
        $admission->update(['discharged_at'=>now()]);
        $admission->room->update(['is_available'=>1]);
        return back();
    }
}
