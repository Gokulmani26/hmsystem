<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist']);
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient','doctor']);
        return view('billing.show', compact('appointment'));
    }

    public function pay(Request $request, Appointment $appointment)
    {
        $request->validate([
            'cost' => 'nullable|numeric',
        ]);

        if ($request->filled('cost')) {
            $appointment->cost = $request->cost;
        }

        $appointment->payment_status = 'paid';
        $appointment->save();

        return back()->with('success','Payment recorded.');
    }
}
