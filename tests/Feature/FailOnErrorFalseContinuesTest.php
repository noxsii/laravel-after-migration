<?php

declare(strict_types=1);

use Illuminate\Database\Events\MigrationEnded;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Noxsi\AfterMigration\Contracts\AfterMigrationHook;
use Noxsi\AfterMigration\Contracts\AfterMigrationJob;
use Noxsi\AfterMigration\Models\AfterMigrationRun;

it('does not throw when hook fails and fail_on_error is false', function (): void {
    Config::set('after-migration.fail_on_error', false);

    $migration = new class extends Migration implements AfterMigrationHook
    {
        public function up(): void {}

        public function down(): void {}

        public function afterMigrationHook(): string
        {
            return FailingHookNoThrow::class;
        }
    };

    Event::dispatch(new MigrationEnded($migration, '2026_01_01_000004_fail_false'));

    expect(true)->toBeTrue(); // reached
});

it('does not persist a run record if hook failed even when fail_on_error is false', function (): void {
    Config::set('after-migration.fail_on_error', false);

    $migration = new class extends Migration implements AfterMigrationHook
    {
        public function up(): void {}

        public function down(): void {}

        public function afterMigrationHook(): string
        {
            return FailingHookNoThrow::class;
        }
    };

    Event::dispatch(new MigrationEnded($migration, '2026_01_01_000004_fail_false_record'));

    expect(AfterMigrationRun::query()->count())->toBe(0);
});

final class FailingHookNoThrow implements AfterMigrationJob
{
    public function handle(): void
    {
        throw new RuntimeException('Boom');
    }
}
