<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertEmployeeUserRequest;
use App\Http\Requests\UserAccountIndexRequest;
use App\Models\Employee;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UserAccountPageController extends Controller
{
    public function index(): View
    {
        $selectedEmployeeId = request()->integer('employee_id') ?: null;

        return view('pages.user-accounts', [
            'selectedEmployeeId' => $selectedEmployeeId,
        ]);
    }

    public function data(UserAccountIndexRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $currentUser = $request->user();
        $assignableRoles = $currentUser?->hasRole('HR Staff')
            ? ['Employee']
            : ['HR Staff', 'Employee'];

        $users = User::query()
            ->with(['roles:name', 'employee.department:id,name'])
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->when($validated['search'] ?? null, function ($query, string $search) {
                $query->where(function ($userQuery) use ($search): void {
                    $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($validated['role'] ?? null, fn ($query, string $role) => $query->role($role))
            ->orderBy('name')
            ->get()
            ->filter(fn (User $user) => $user->roles->pluck('name')->intersect($assignableRoles)->isNotEmpty())
            ->values()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name')->values(),
                'role' => $user->roles->pluck('name')->first(),
                'employee_id' => $user->employee?->id,
                'department' => $user->employee?->department?->name,
                'employee_status' => $user->employee?->status,
            ]);

        $availableEmployees = Employee::query()
            ->with('department:id,name')
            ->when($currentUser?->hasRole('HR Staff'), fn ($query) => $query->where(function ($employeeQuery): void {
                $employeeQuery->whereNull('user_id')->orWhereHas('user', fn ($userQuery) => $userQuery->role('Employee'));
            }))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->map(fn (Employee $employee) => [
                'id' => $employee->id,
                'label' => trim("{$employee->first_name} {$employee->last_name}") . ' - ' . $employee->department?->name,
                'user_id' => $employee->user_id,
            ]);

        return response()->json([
            'manageable' => $currentUser?->can('manage users') ?? false,
            'roles' => $assignableRoles,
            'employees' => $availableEmployees,
            'users' => $users,
        ]);
    }

    public function store(UpsertEmployeeUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $employee = Employee::query()->findOrFail($data['employee_id']);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$data['role']]);
        $employee->update(['user_id' => $user->id]);

        ActivityLogger::log('user.created', 'Created user account for ' . $user->name . ' with role ' . $data['role'], $user);

        return response()->json([
            'message' => 'User account created successfully.',
            'user_id' => $user->id,
        ]);
    }

    public function update(UpsertEmployeeUserRequest $request, User $user): JsonResponse
    {
        abort_unless(! $request->user()?->hasRole('HR Staff') || $user->hasRole('Employee'), 403);

        $data = $request->validated();
        $employee = Employee::query()->findOrFail($data['employee_id']);
        $previousEmployee = $user->employee;

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => filled($data['password'] ?? null) ? Hash::make($data['password']) : $user->password,
        ]);

        $user->syncRoles([$data['role']]);

        if ($previousEmployee && $previousEmployee->id !== $employee->id) {
            $previousEmployee->update(['user_id' => null]);
        }

        $employee->update(['user_id' => $user->id]);

        ActivityLogger::log('user.updated', 'Updated user account for ' . $user->name . ' with role ' . $data['role'], $user);

        return response()->json([
            'message' => 'User account updated successfully.',
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        abort_unless(! request()->user()?->hasRole('HR Staff') || $user->hasRole('Employee'), 403);

        $name = $user->name;
        $user->employee()?->update(['user_id' => null]);
        $user->delete();

        ActivityLogger::log('user.deleted', 'Deleted user account for ' . $name);

        return response()->json([
            'message' => 'User account deleted successfully.',
        ]);
    }
}
