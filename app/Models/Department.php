<?php

namespace App\Models;

use App\Support\ActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    protected static function booted(): void
    {
        static::created(function (Department $department): void {
            ActivityLogger::log('department.created', 'Created department ' . $department->name, $department);
        });

        static::updated(function (Department $department): void {
            $changes = array_keys(array_diff_key($department->getChanges(), ['updated_at' => true]));

            if ($changes === []) {
                return;
            }

            ActivityLogger::log('department.updated', 'Updated department ' . $department->name, $department, ['changed' => $changes]);
        });

        static::deleted(function (Department $department): void {
            ActivityLogger::log('department.deleted', 'Deleted department ' . $department->name);
        });
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
