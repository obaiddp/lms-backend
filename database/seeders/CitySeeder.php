<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $pakistanId = DB::table('countries')->where('short_name', 'PK')->value('id');

        if (!$pakistanId) {
            $this->command?->warn('Pakistan not found. Run CountrySeeder first.');
            return;
        }

        $citiesByState = [
            'Punjab' => ['Lahore', 'Faisalabad', 'Rawalpindi', 'Multan', 'Gujranwala', 'Sialkot', 'Bahawalpur', 'Sargodha', 'Sahiwal', 'Gujrat', 'Jhelum', 'Sheikhupura'],
            'Sindh' => ['Karachi', 'Hyderabad', 'Sukkur', 'Larkana', 'Mirpur Khas', 'Nawabshah'],
            'Khyber Pakhtunkhwa' => ['Peshawar', 'Mardan', 'Abbottabad', 'Mingora', 'Kohat', 'Mansehra', 'Swabi', 'Dera Ismail Khan', 'Bannu'],
            'Balochistan' => ['Quetta', 'Gwadar', 'Turbat', 'Khuzdar', 'Sibi'],
            'Islamabad Capital Territory' => ['Islamabad'],
            'Azad Jammu and Kashmir' => ['Muzaffarabad', 'Mirpur', 'Kotli'],
            'Gilgit-Baltistan' => ['Gilgit', 'Skardu'],
        ];

        foreach ($citiesByState as $stateName => $cities) {
            $stateId = DB::table('states')
                ->where('country_id', $pakistanId)
                ->where('name', $stateName)
                ->value('id');

            if (!$stateId) {
                continue;
            }

            foreach ($cities as $city) {
                DB::table('cities')->updateOrInsert(
                    ['state_id' => $stateId, 'name' => $city],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}