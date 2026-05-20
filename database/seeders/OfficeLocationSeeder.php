<?php

namespace Database\Seeders;

use App\Models\OfficeLocation;
use Illuminate\Database\Seeder;

class OfficeLocationSeeder extends Seeder
{
    public function run(): void
    {
        OfficeLocation::updateOrCreate(
            ['name' => 'Lokasi Kantor Utama'],
            [
                'latitude' => -5.3971390,
                'longitude' => 105.2667890,
                'radius' => 100,
            ]
        );
    }
}