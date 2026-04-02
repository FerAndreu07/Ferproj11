<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public static function log(string $action, string $description, Model|int|null $subject = null, array $properties = []): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        ActivityLog::query()->create([
            'causer_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject instanceof Model ? $subject::class : null,
            'subject_id' => $subject instanceof Model ? $subject->getKey() : (is_int($subject) ? $subject : null),
            'properties' => $properties ?: null,
        ]);
    }
}
