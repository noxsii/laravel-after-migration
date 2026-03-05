<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Events\Listeners;

use Illuminate\Database\Events\MigrationEnded;
use Noxsi\AfterMigration\Contracts\AfterMigrationHook;
use Noxsi\AfterMigration\Support\HookRunner;
use Noxsi\AfterMigration\Support\MigrationNameResolver;
use Throwable;

final readonly class RunAfterMigrationHookListener
{
    public function __construct(
        private HookRunner $runner,
        private MigrationNameResolver $nameResolver,
    ) {}

    /**
     * @throws Throwable
     */
    public function handle(MigrationEnded $event): void
    {
        $migration = $event->migration;

        if (! $migration instanceof AfterMigrationHook) {
            return;
        }

        $migrationName = $this->nameResolver->resolve($event);
        $hookClass = $migration->afterMigrationHook();

        $this->runner->runOnce($migrationName, $hookClass);
    }
}
