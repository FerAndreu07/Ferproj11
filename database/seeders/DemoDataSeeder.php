<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $departments = collect([
            [
                'name' => 'Human Resources',
                'description' => 'Supports hiring, onboarding, employee relations, and workplace culture.',
            ],
            [
                'name' => 'Engineering',
                'description' => 'Builds and maintains internal systems, portals, and digital services.',
            ],
            [
                'name' => 'Finance',
                'description' => 'Manages payroll, reporting, planning, and financial operations.',
            ],
            [
                'name' => 'Operations',
                'description' => 'Coordinates day-to-day workflows, logistics, and service delivery.',
            ],
        ])->map(fn (array $department) => Department::query()->firstOrCreate(['name' => $department['name']], $department));

        $hrUser = User::query()->firstOrCreate(
            ['email' => 'hr.staff@ems.test'],
            ['name' => 'Harper Reyes', 'password' => bcrypt('password'), 'email_verified_at' => now()],
        );
        $hrUser->syncRoles(['HR Staff']);

        $employeeUsers = User::factory(8)->create();
        $employeeUsers->each(fn (User $user) => $user->syncRoles(['Employee']));

        $employeeUsers->prepend($hrUser)->each(function (User $user, int $index) use ($departments): void {
            Employee::query()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'department_id' => $departments[$index % $departments->count()]->id,
                    'first_name' => str($user->name)->before(' ')->toString(),
                    'last_name' => str($user->name)->after(' ')->toString(),
                    'email' => $user->email,
                    'phone' => fake()->phoneNumber(),
                    'address' => fake()->streetAddress(),
                    'position' => fake()->randomElement(array_keys(config('employee.positions'))),
                    'hire_date' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
                    'status' => fake()->randomElement(['active', 'active', 'probationary', 'on_leave']),
                ],
            );
        });
    }
}
