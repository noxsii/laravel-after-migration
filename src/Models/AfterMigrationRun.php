<?php

declare(strict_types=1);

namespace Noxsi\AfterMigration\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $migration
 * @property string $hook
 * @property string $ran_at
 */
final class AfterMigrationRun extends Model
{
    protected $table = 'after_migration_runs';

    public $timestamps = false;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'migration',
        'hook',
        'ran_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'ran_at' => 'datetime',
    ];
}
