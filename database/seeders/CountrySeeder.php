<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        // [short_name, country_name, phonecode, continent]
        $countries = [
            ['PK', 'Pakistan', '92', 'Asia'],
            ['SA', 'Saudi Arabia', '966', 'Asia'],
            ['AE', 'United Arab Emirates', '971', 'Asia'],
            ['QA', 'Qatar', '974', 'Asia'],
            ['KW', 'Kuwait', '965', 'Asia'],
            ['OM', 'Oman', '968', 'Asia'],
            ['IN', 'India', '91', 'Asia'],
            ['BD', 'Bangladesh', '880', 'Asia'],
            ['MY', 'Malaysia', '60', 'Asia'],
            ['TR', 'Turkey', '90', 'Asia'],
            ['GB', 'United Kingdom', '44', 'Europe'],
            ['US', 'United States', '1', 'North America'],
            ['CA', 'Canada', '1', 'North America'],
            ['AU', 'Australia', '61', 'Oceania'],
        ];

        foreach ($countries as [$short, $name, $phone, $continent]) {
            DB::table('countries')->updateOrInsert(
                ['short_name' => $short],
                [
                    'country_name' => $name,
                    'slug' => Str::slug($name),
                    'phonecode' => $phone,
                    'continent' => $continent,
                    'flag' => '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}