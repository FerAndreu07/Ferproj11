<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('pages.dashboard');
    }

    public function stats(): JsonResponse
    {
        $recentEmployees = Employee::query()
            ->with(['department:id,name', 'user:id,name'])
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (Employee $employee) => [
                'id' => $employee->id,
                'name' => trim("{$employee->first_name} {$employee->last_name}"),
                'initials' => $employee->initials,
                'avatar_url' => $employee->avatar_url,
                'department' => $employee->department?->name,
                'position' => $employee->position,
                'status' => $employee->status,
                'hire_date' => optional($employee->hire_date)->toDateString(),
                'created_at_human' => $employee->created_at?->diffForHumans(),
                'is_new' => $employee->created_at?->greaterThanOrEqualTo(now()->subDays(7)) ?? false,
            ]);

        return response()->json([
            'totals' => [
                'employees' => Employee::query()->count(),
                'departments' => Department::query()->count(),
                'active_users' => User::query()->count(),
            ],
            'recent_employees' => $recentEmployees,
        ]);
    }
}
