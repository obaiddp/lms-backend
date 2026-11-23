<?php

namespace Database\Seeders;

use App\Models\ResourceCategory;
use Illuminate\Database\Seeder;


class ResourceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'name' => 'Video',
                'category_types' => 'mp4,webm,mkv',
                'description' => 'Video files',
            ],
            [
                'id' => 2,
                'name' => 'Audio',
                'category_types' => 'mp3,wav,m4a',
                'description' => 'Audio files',
            ],
            [
                'id' => 3,
                'name' => 'Image',
                'category_types' => 'jpg,png,gif,webp',
                'description' => 'Image files',
            ],
            [
                'id' => 4,
                'name' => 'PDF',
                'category_types' => 'pdf',
                'description' => 'PDF files',
            ],
            [
                'id' => 5,
                'name' => 'Slide Document',
                'category_types' => 'zip',
                'description' => 'Slide presentation ZIP files',
            ],
            [
                'id' => 6,
                'name' => 'Text',
                'category_types' => 'text',
                'description' => 'Text resources',
            ],
            [
                'id' => 7,
                'name' => 'Youtube',
                'category_types' => 'youtube',
                'description' => 'YouTube video resources',
            ],
        ];

        foreach ($rows as $row) {
            ResourceCategory::updateOrCreate(
                ['id' => $row['id']],
                [
                    'name'           => $row['name'],
                    'category_types' => $row['category_types'],
                    'description'    => $row['description'],
                    'created_by'     => 1,
                    'updated_by'     => 1,
                ]
            );
        }
    }
}
