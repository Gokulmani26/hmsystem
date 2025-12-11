<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        Patient::insert([
            ['patientid'=>'P100','fullname'=>'Alice Brown','age'=>29,'gender'=>'female','phone'=>'555-0100','created_at'=>now(),'updated_at'=>now()],
            ['patientid'=>'P101','fullname'=>'Bob Clark','age'=>45,'gender'=>'male','phone'=>'555-0101','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
