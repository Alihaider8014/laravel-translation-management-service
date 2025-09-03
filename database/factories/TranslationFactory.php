<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Translation;
use Illuminate\Support\Str;

class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $key = $this->faker->unique()->lexify('key_????????');
        $locales = ['en', 'fr', 'es', 'de', 'ur'];
        $tagsPool = ['web', 'mobile', 'desktop', 'invoice', 'pos'];

        return [
            'key' => $key,
            'locale' => $this->faker->randomElement($locales),
            'value' => $this->faker->sentence(4),
            'tags' => $this->faker->randomElements($tagsPool, $this->faker->numberBetween(1,2)),
        ];
    }
}
