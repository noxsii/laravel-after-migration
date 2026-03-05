<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Tests\Support\Hooks;

use Noxsi\AfterMigration\Contracts\AfterMigrationJob;

final class CountingHook implements AfterMigrationJob
{
    public static int $runs = 0;

    public function handle(): void
    {
        self::$runs++;
    }
}
