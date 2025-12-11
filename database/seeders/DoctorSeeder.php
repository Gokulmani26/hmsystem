<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        Doctor::insert([
            ['doctorid'=>'D100','fullname'=>'Dr John Smith','specialization'=>'General Medicine','created_at'=>now(),'updated_at'=>now()],
            ['doctorid'=>'D101','fullname'=>'Dr Anna Lee','specialization'=>'Pediatrics','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
