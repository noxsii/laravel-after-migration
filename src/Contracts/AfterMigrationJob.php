<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Contracts;

interface AfterMigrationJob
{
    public function handle(): void;
}
