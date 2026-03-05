<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Contracts;

interface AfterMigrationHook
{
    /**
     * @return class-string<AfterMigrationJob>
     */
    public function afterMigrationHook(): string;
}
