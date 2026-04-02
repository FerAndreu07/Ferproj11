<?php

namespace App\Models;

use App\Support\ActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'avatar_path',
        'position',
        'hire_date',
        'status',
    ];

    protected static function booted(): void
    {
        static::created(function (Employee $employee): void {
            ActivityLogger::log('employee.created', 'Created employee ' . trim("{$employee->first_name} {$employee->last_name}"), $employee);
        });

        static::updated(function (Employee $employee): void {
            $changes = array_keys(array_diff_key($employee->getChanges(), ['updated_at' => true]));

            if ($changes === []) {
                return;
            }

            ActivityLogger::log(
                'employee.updated',
                'Updated employee ' . trim("{$employee->first_name} {$employee->last_name}"),
                $employee,
                ['changed' => $changes],
            );
        });

        static::deleted(function (Employee $employee): void {
            ActivityLogger::log('employee.deleted', 'Deleted employee ' . trim("{$employee->first_name} {$employee->last_name}"));
        });
    }

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path
            ? Storage::disk('public')->url($this->avatar_path)
            : null;
    }

    public function getInitialsAttribute(): string
    {
        return Str::upper(
            Str::substr($this->first_name, 0, 1)
            . Str::substr($this->last_name, 0, 1)
        );
    }
}
