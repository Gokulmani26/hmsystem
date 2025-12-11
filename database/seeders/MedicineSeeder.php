<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Medicine;

class MedicineSeeder extends Seeder {
    public function run(): void {
        Medicine::insert([
            ['name'=>'Paracetamol','sku'=>'PARA100','stock'=>100,'price'=>0.50,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Amoxicillin','sku'=>'AMX200','stock'=>50,'price'=>1.25,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
