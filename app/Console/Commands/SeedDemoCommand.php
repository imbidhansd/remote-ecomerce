<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SeedDemoCommand extends Command
{
    protected $signature = 'bumppa:seed-demo {--fresh : Run migrate:fresh before seeding}';

    protected $description = 'Run all demo/imported seeders (and optionally refresh the database) in one command.';

    public function handle(): int
    {
        if ($this->option('fresh')) {
            $this->call('migrate:fresh', ['--force' => true]);
        } else {
            $this->call('migrate', ['--force' => true]);
        }

        $this->call('db:seed', ['--force' => true]);

        $this->info('Demo data seeded successfully.');
        return Command::SUCCESS;
    }
}
