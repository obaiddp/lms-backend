<?php

namespace Database\Seeders;

use App\Models\ResourceCategory;
use Illuminate\Database\Seeder;

class ResourceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Video',        'category_types' => 'mp4,webm,mov',      'description' => 'Video files'],
            ['id' => 2, 'name' => 'Audio',        'category_types' => 'mp3,wav',           'description' => 'Audio files'],
            ['id' => 3, 'name' => 'Image',        'category_types' => 'jpg,jpeg,png,gif',  'description' => 'Image files'],
            ['id' => 4, 'name' => 'PDF',          'category_types' => 'pdf',               'description' => 'PDF files'],
            ['id' => 5, 'name' => 'Document',     'category_types' => 'doc,docx,txt',      'description' => 'Document files'],
            ['id' => 6, 'name' => 'Presentation', 'category_types' => 'ppt,pptx',          'description' => 'Presentation files'],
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
