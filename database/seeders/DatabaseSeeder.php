<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@explore.test'],['name'=>'Administrator','password'=>Hash::make('password'),'role'=>'admin']);
        User::updateOrCreate(['email'=>'user@explore.test'],['name'=>'Pelanggan Demo','password'=>Hash::make('password'),'role'=>'user']);

        $bali = Destination::firstOrCreate(['name'=>'Bali'],['location'=>'Bali, Indonesia','description'=>'Pantai, budaya, dan alam Bali.']);
        $lombok = Destination::firstOrCreate(['name'=>'Lombok'],['location'=>'Nusa Tenggara Barat','description'=>'Pantai eksotis dan perbukitan.']);
        Package::firstOrCreate(['name'=>'Eksplorasi Bali 3 Hari'],['destination_id'=>$bali->id,'description'=>'Kunjungan pantai, pura, dan pusat budaya.','duration_days'=>3,'price'=>1850000,'quota'=>25,'is_active'=>true]);
        Package::firstOrCreate(['name'=>'Pesona Lombok 2 Hari'],['destination_id'=>$lombok->id,'description'=>'Jelajahi pantai dan panorama alam Lombok.','duration_days'=>2,'price'=>1250000,'quota'=>20,'is_active'=>true]);
    }
}
