<?php

namespace Database\Factories;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    public function definition(): array
    {
        return [
            'locale_id' => Locale::inRandomOrder()->first()->id,
            'tag_id' => Tag::inRandomOrder()->first()->id,
            'key' => $this->faker->lexify('key_????????'),
            'content' => $this->faker->sentence,
        ];
    }
}