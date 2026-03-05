<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Noxsi\AfterMigration\Contracts\AfterMigrationHook;
use Noxsi\AfterMigration\Tests\Support\Hooks\CountingHook;

return new class extends Migration implements AfterMigrationHook
{
    public function up(): void {}

    public function down(): void {}

    public function afterMigrationHook(): string
    {
        return CountingHook::class;
    }
};
