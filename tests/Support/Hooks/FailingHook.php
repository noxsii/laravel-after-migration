<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Tests\Support\Hooks;

use Noxsi\AfterMigration\Contracts\AfterMigrationJob;
use RuntimeException;

final class FailingHook implements AfterMigrationJob
{
    public function handle(): void
    {
        throw new RuntimeException('Boom');
    }
}
