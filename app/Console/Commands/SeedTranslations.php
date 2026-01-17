<?php

namespace App\Console\Commands;

use App\Models\Translation;
use Illuminate\Console\Command;

class SeedTranslations extends Command
{
    protected $signature = 'translations:seed {count=100000}';

    protected $description = 'Seed the database with translations';

    public function handle(): void
    {
        $count = (int) $this->argument('count');

        $this->info("Seeding {$count} translations...");

        $batchSize = 1000;
        $batches = ceil($count / $batchSize);

        for ($i = 0; $i < $batches; $i++) {
            $remaining = $count - ($i * $batchSize);
            $currentBatchSize = min($batchSize, $remaining);

            Translation::factory()->count($currentBatchSize)->create();

            $this->info("Seeded batch " . ($i + 1) . " of {$batches} ({$currentBatchSize} translations)");
        }

        $this->info('Seeding completed.');
    }
}