<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;

class ExportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin,receptionist']);
    }

    public function patientsCsv()
    {
        $rows = Patient::all();
        $csv  = "id,patientid,fullname,age,gender,phone\n";
        foreach ($rows as $r) {
            $csv .= implode(',', [
                $r->id,
                $r->patientid,
                '"'.$r->fullname.'"',
                $r->age,
                $r->gender,
                $r->phone,
            ])."\n";
        }
        return response($csv,200,[
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="patients.csv"',
        ]);
    }

    public function appointmentsCsv()
    {
        $rows = Appointment::with(['patient','doctor'])->get();
        $csv  = "id,appointmentid,patient,doctor,date,time,cost,status\n";
        foreach ($rows as $r) {
            $csv .= implode(',', [
                $r->id,
                $r->appointmentid,
                '"'.optional($r->patient)->fullname.'"',
                '"'.optional($r->doctor)->fullname.'"',
                $r->date,
                $r->time,
                $r->cost,
                $r->payment_status,
            ])."\n";
        }
        return response($csv,200,[
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="appointments.csv"',
        ]);
    }

    public function billingSummary()
    {
        $rows = Appointment::with('patient')->get();
        $csv  = "appointmentid,patient,cost,status\n";
        foreach ($rows as $r) {
            $csv .= implode(',', [
                $r->appointmentid,
                '"'.optional($r->patient)->fullname.'"',
                $r->cost,
                $r->payment_status,
            ])."\n";
        }
        return response($csv,200,[
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="billing.csv"',
        ]);
    }
}
