<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'mobile'],
            ['name' => 'desktop'],
            ['name' => 'web'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}