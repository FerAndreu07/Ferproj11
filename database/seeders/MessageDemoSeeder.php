<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@ems.test')->first();
        $hrUser = User::query()->where('email', 'hr.staff@ems.test')->first();
        $firstEmployee = User::query()
            ->role('Employee')
            ->where('email', '!=', 'hr.staff@ems.test')
            ->orderBy('id')
            ->first();

        if (! $admin || ! $hrUser) {
            return;
        }

        Message::query()->firstOrCreate(
            [
                'sender_id' => $admin->id,
                'recipient_id' => $hrUser->id,
                'body' => 'Please review the new employee roster before noon.',
            ],
            ['created_at' => now()->subHours(5), 'updated_at' => now()->subHours(5)]
        );

        Message::query()->firstOrCreate(
            [
                'sender_id' => $hrUser->id,
                'recipient_id' => $admin->id,
                'body' => 'On it. I will send you the updated staffing summary shortly.',
            ],
            ['created_at' => now()->subHours(4), 'updated_at' => now()->subHours(4), 'read_at' => now()->subHours(3)]
        );

        if ($firstEmployee) {
            Message::query()->firstOrCreate(
                [
                    'sender_id' => $firstEmployee->id,
                    'recipient_id' => $hrUser->id,
                    'body' => 'Hi HR, can you help me confirm my department assignment?',
                ],
                ['created_at' => now()->subHours(2), 'updated_at' => now()->subHours(2)]
            );
        }
    }
}
