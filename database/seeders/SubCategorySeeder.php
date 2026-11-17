<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $subcategories = [
            'Quran' => ['Nazra Quran', 'Quran Memorization', 'Tajweed'],
            'Islamic Studies' => ['Fiqh', 'Seerah', 'Hadith'],
            'Arabic' => ['Arabic Reading', 'Arabic Grammar', 'Arabic Conversation'],
        ];

        foreach ($subcategories as $categoryName => $names) {
            $category = Category::where('slug', Str::slug($categoryName))->firstOrFail();

            foreach ($names as $sortOrder => $name) {
                Subcategory::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'uuid' => (string) Str::uuid(),
                        'name' => $name,
                        'sort_order' => $sortOrder,
                    ]
                );
            }
        }
    }
}