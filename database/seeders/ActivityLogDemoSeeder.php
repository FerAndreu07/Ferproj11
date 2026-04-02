<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@ems.test')->first();
        $hr = User::query()->where('email', 'hr.staff@ems.test')->first();

        if (! $admin || ! $hr) {
            return;
        }

        ActivityLog::query()->firstOrCreate([
            'causer_id' => $admin->id,
            'action' => 'auth.login',
            'description' => 'Logged into the system as ' . $admin->name,
        ]);

        ActivityLog::query()->firstOrCreate([
            'causer_id' => $hr->id,
            'action' => 'employee.updated',
            'description' => 'Updated employee roster details from the staff dashboard.',
        ]);

        ActivityLog::query()->firstOrCreate([
            'causer_id' => $hr->id,
            'action' => 'message.sent',
            'description' => 'Sent a message to EMS Admin.',
        ]);
    }
}
