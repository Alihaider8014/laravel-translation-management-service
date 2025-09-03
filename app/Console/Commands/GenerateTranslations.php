<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use App\Models\Translation;
use Faker\Factory as Faker;

class GenerateTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translations:generate {count=100000} {--batch=1000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate translations in batches for performance testing';


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = (int)$this->argument('count');
        $batch = (int)$this->option('batch');
        $faker = Faker::create();
        $locales = ['en', 'fr', 'es', 'de', 'ur'];
        $tagsPool = ['web','mobile','desktop','invoice','pos'];

        $this->info("Generating {$count} translations (batch {$batch})...");

        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $key = 'k_' . Str::random(10) . '_' . $i;
            $locale = $faker->randomElement($locales);
            $value = $faker->sentence(6);
            $tags = json_encode($faker->randomElements($tagsPool, rand(1,2)));
            $now = now();

            $rows[] = [
                'key' => $key,
                'locale' => $locale,
                'value' => $value,
                'tags' => $tags,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($rows) === $batch) {
                \DB::table('translations')->insert($rows);
                $rows = [];
                $this->info("Inserted {$i} rows...");
            }
        }

        if (!empty($rows)) {
            \DB::table('translations')->insert($rows);
        }

        $this->info("Done. Generated {$count} translations.");
        return 0;
    }
}
