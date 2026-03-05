<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Providers;

use Illuminate\Database\Events\MigrationEnded;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Noxsi\AfterMigration\Events\Listeners\RunAfterMigrationHookListener;

final class AfterMigrationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom($this->packagePath('config/after-migration.php'), 'after-migration');
    }

    public function boot(): void
    {
        $this->publishes([
            $this->packagePath('config/after-migration.php') => config_path('after-migration.php'),
        ], 'after-migration-config');

        $this->publishes([
            $this->packagePath('database/migrations/2026_01_01_000000_create_after_migration_runs_table.php') => database_path('migrations/'.date('Y_m_d_His').'_create_after_migration_runs_table.php'),
        ], 'after-migration-migrations');

        Event::listen(MigrationEnded::class, RunAfterMigrationHookListener::class);
    }

    private function packagePath(string $path): string
    {
        return dirname(__DIR__, 2).'/'.ltrim($path, '/');
    }
}
