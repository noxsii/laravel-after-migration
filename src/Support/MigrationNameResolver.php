<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Support;

use Illuminate\Database\Events\MigrationEnded;
use ReflectionClass;

final class MigrationNameResolver
{
    public function resolve(MigrationEnded $event): string
    {
        if (property_exists($event, 'migrationName') && is_string($event->migrationName) && $event->migrationName !== '') {
            return $event->migrationName;
        }

        $migration = $event->migration;

        $file = new ReflectionClass($migration)->getFileName();

        if (is_string($file) && $file !== '') {
            return pathinfo($file, PATHINFO_FILENAME);
        }

        return get_class($migration);
    }
}
