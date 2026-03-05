<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Noxsi\AfterMigration\Contracts\AfterMigrationJob;
use Noxsi\AfterMigration\Models\AfterMigrationRun;
use Throwable;

final class HookRunner
{
    /**
     * @param  class-string<AfterMigrationJob>  $hookClass
     *
     * @throws Throwable
     */
    public function runOnce(string $migrationName, string $hookClass): void
    {
        $alreadyRun = AfterMigrationRun::query()
            ->where('migration', $migrationName)
            ->where('hook', $hookClass)
            ->exists();

        if ($alreadyRun) {
            return;
        }

        try {
            /** @var AfterMigrationJob $hook */
            $hook = resolve($hookClass);

            $hook->handle();

            AfterMigrationRun::query()->create([
                'migration' => $migrationName,
                'hook' => $hookClass,
                'ran_at' => Carbon::now(),
            ]);
        } catch (Throwable $e) {
            Log::error('After-migration hook failed.', [
                'migration' => $migrationName,
                'hook' => $hookClass,
                'exception' => $e,
            ]);

            if (Config::get('after-migration.fail_on_error', true)) {
                throw $e;
            }
        }
    }
}
