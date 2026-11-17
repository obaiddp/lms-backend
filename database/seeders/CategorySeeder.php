<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Quran', 'category_type' => 1],
            ['name' => 'Islamic Studies', 'category_type' => 2],
            ['name' => 'Arabic', 'category_type' => 2],
        ];

        foreach ($categories as $index => $categoryData) {
            $slug = Str::slug($categoryData['name']);

            $category = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $categoryData['name'],
                    'uuid' => (string) Str::uuid(),
                    'status' => 1,
                    'is_feature' => $index < 2 ? 'yes' : 'no',
                    'category_type' => $categoryData['category_type'],
                    'sort_order' => $index,
                ]
            );

            if ((int) $category->status !== 1) {
                $category->forceFill(['status' => 1])->save();
            }
        }
    }
}