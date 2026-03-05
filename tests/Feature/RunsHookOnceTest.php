<?php

declare(strict_types=1);

use Illuminate\Database\Events\MigrationEnded;
use Illuminate\Support\Facades\Event;
use Noxsi\AfterMigration\Models\AfterMigrationRun;
use Noxsi\AfterMigration\Tests\Support\Hooks\CountingHook;

it('runs a hook only once for the same migration + hook', function (): void {
    CountingHook::$runs = 0;

    $migration = require __DIR__.'/../Support/Migrations/2026_01_01_000001_test_migration.php';

    Event::dispatch(new MigrationEnded($migration, 'up'));
    Event::dispatch(new MigrationEnded($migration, 'up'));

    expect(CountingHook::$runs)->toBe(1);

    $record = AfterMigrationRun::query()->first();
    expect($record)->not->toBeNull()
        ->and($record->migration)->toBe('2026_01_01_000001_test_migration')
        ->and($record->hook)->toBe(CountingHook::class);
});
