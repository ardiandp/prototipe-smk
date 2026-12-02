<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    /** Run the database seeds. */
    public function run(): void
    {
        SchoolProfile::updateOrCreate(
            ['npsn' => '12345678'],
            [
                'name' => 'SMK Contoh Nusantara',
                'address' => 'Jl. Contoh No. 1, Kota Contoh',
                'phone' => '08123456789',
                'email' => 'info@smkcontoh.sch.id',
            ]
        );
    }
}
