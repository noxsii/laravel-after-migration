<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('after_migration_runs', static function (Blueprint $table): void {
            $table->id();

            $table->string('migration', 255);
            $table->string('hook', 255);
            $table->timestamp('ran_at');

            $table->unique(['migration', 'hook']);
            $table->index('migration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('after_migration_runs');
    }
};
