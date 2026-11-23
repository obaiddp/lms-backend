<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseTagSeeder extends Seeder
{
    public function run(): void
    {
        $categoryTags = [
            'q' => ['q1', 'q2', 'q3'],
            'a' => ['a1', 'a2', 'a3'],
        ];

        $tags = Tag::all()->keyBy('slug');
        $fallbackTag = $tags->get('online-learning');

        Course::with('category')->cursor()->each(function (Course $course) use ($categoryTags, $tags, $fallbackTag) {
            $categorySlug = optional($course->category)->slug;
            $tagNames = $categoryTags[$categorySlug] ?? [];

            $tagIds = collect($tagNames)
                ->map(fn (string $name) => $tags->get(Str::slug($name))?->id)
                ->filter()
                ->values();

            if ($tagIds->isEmpty() && $fallbackTag) {
                $tagIds->push($fallbackTag->id);
            }

            if ($tagIds->isNotEmpty()) {
                $course->tags()->syncWithoutDetaching($tagIds->all());
            }
        });
    }
}