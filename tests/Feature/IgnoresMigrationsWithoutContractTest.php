<?php

declare(strict_types=1);

use Illuminate\Database\Events\MigrationEnded;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Event;
use Noxsi\AfterMigration\Models\AfterMigrationRun;

it('ignores migrations that do not implement AfterMigrationHook', function (): void {
    $migration = new class extends Migration
    {
        public function up(): void {}

        public function down(): void {}
    };

    Event::dispatch(new MigrationEnded($migration, '2026_01_01_000002_no_contract'));

    expect(AfterMigrationRun::query()->count())->toBe(0);
});
