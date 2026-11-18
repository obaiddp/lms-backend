<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $pakistanId = DB::table('countries')->where('short_name', 'PK')->value('id');

        if (!$pakistanId) {
            $this->command?->warn('Pakistan not found. Run CountrySeeder first.');
            return;
        }

        $states = [
            'Punjab',
            'Sindh',
            'Khyber Pakhtunkhwa',
            'Balochistan',
            'Islamabad Capital Territory',
            'Azad Jammu and Kashmir',
            'Gilgit-Baltistan',
        ];

        foreach ($states as $name) {
            DB::table('states')->updateOrInsert(
                ['country_id' => $pakistanId, 'name' => $name],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}