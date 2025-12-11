<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder {
    public function run(): void {
        Room::insert([
            ['room_number'=>'101','type'=>'General','is_available'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['room_number'=>'102','type'=>'ICU','is_available'=>1,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
