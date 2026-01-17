<?php

namespace Database\Seeders;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Database\Seeder;

class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        $locales = Locale::all();
        $tags = Tag::all();

        if ($locales->isEmpty() || $tags->isEmpty()) {
            return; // Skip if no locales or tags
        }

        $translations = [
            [
                'locale_id' => $locales->where('code', 'en')->first()->id ?? $locales->random()->id,
                'tag_id' => $tags->where('name', 'web')->first()->id ?? $tags->random()->id,
                'key' => 'welcome_message',
                'content' => 'Welcome to our application!',
            ],
            [
                'locale_id' => $locales->where('code', 'fr')->first()->id ?? $locales->random()->id,
                'tag_id' => $tags->where('name', 'mobile')->first()->id ?? $tags->random()->id,
                'key' => 'login_button',
                'content' => 'Se connecter',
            ],
            [
                'locale_id' => $locales->where('code', 'es')->first()->id ?? $locales->random()->id,
                'tag_id' => $tags->where('name', 'desktop')->first()->id ?? $tags->random()->id,
                'key' => 'error_message',
                'content' => 'Ha ocurrido un error.',
            ],
            [
                'locale_id' => $locales->random()->id,
                'tag_id' => $tags->random()->id,
                'key' => 'save_button',
                'content' => 'Save',
            ],
            [
                'locale_id' => $locales->random()->id,
                'tag_id' => $tags->random()->id,
                'key' => 'cancel_button',
                'content' => 'Cancel',
            ],
        ];

        foreach ($translations as $translation) {
            Translation::create($translation);
        }

        // Additionally, create some using factory for variety
        Translation::factory(10)->create();
    }
}