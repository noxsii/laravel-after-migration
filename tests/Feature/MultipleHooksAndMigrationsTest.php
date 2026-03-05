<?php

declare(strict_types=1);

use Illuminate\Database\Events\MigrationEnded;
use Illuminate\Support\Facades\Event;
use Noxsi\AfterMigration\Models\AfterMigrationRun;
use Noxsi\AfterMigration\Tests\Support\Hooks\CountingHook;

it('runs the same hook for different migration names', function (): void {
    CountingHook::$runs = 0;

    $migration1 = require __DIR__.'/../Support/Migrations/2026_01_01_000006_m1.php';
    $migration2 = require __DIR__.'/../Support/Migrations/2026_01_01_000007_m2.php';

    Event::dispatch(new MigrationEnded($migration1, 'up'));
    Event::dispatch(new MigrationEnded($migration2, 'up'));

    expect(CountingHook::$runs)->toBe(2);

    $migrations = AfterMigrationRun::query()->pluck('migration')->all();

    expect($migrations)->toContain('2026_01_01_000006_m1')
        ->and($migrations)->toContain('2026_01_01_000007_m2');
});
