<?php

declare(strict_types=1);

use Illuminate\Database\Events\MigrationEnded;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Noxsi\AfterMigration\Contracts\AfterMigrationHook;
use Noxsi\AfterMigration\Contracts\AfterMigrationJob;
use Noxsi\AfterMigration\Models\AfterMigrationRun;

it('throws when hook fails and fail_on_error is true', function (): void {
    Config::set('after-migration.fail_on_error', true);

    $migration = new class extends Migration implements AfterMigrationHook
    {
        public function up(): void {}

        public function down(): void {}

        public function afterMigrationHook(): string
        {
            return FailingHook::class;
        }
    };

    Event::dispatch(new MigrationEnded($migration, '2026_01_01_000003_fail_true'));
})->throws(RuntimeException::class);

it('does not persist a run record if hook failed', function (): void {
    Config::set('after-migration.fail_on_error', true);

    $migration = new class extends Migration implements AfterMigrationHook
    {
        public function up(): void {}

        public function down(): void {}

        public function afterMigrationHook(): string
        {
            return FailingHook::class;
        }
    };

    try {
        Event::dispatch(new MigrationEnded($migration, '2026_01_01_000003_fail_true_record'));
    } catch (RuntimeException) {
        // expected
    }

    expect(AfterMigrationRun::query()->count())->toBe(0);
});

final class FailingHook implements AfterMigrationJob
{
    public function handle(): void
    {
        throw new RuntimeException('Boom');
    }
}
