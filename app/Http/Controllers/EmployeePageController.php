<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeIndexRequest;
use App\Http\Requests\UpsertEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class EmployeePageController extends Controller
{
    public function index(): View
    {
        return view('pages.employees');
    }

    public function data(EmployeeIndexRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $employees = Employee::query()
            ->with(['department:id,name', 'user:id,name,email'])
            ->when($validated['search'] ?? null, function ($query, string $search) {
                $query->where(function ($employeeQuery) use ($search): void {
                    $employeeQuery
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->when($validated['department_id'] ?? null, fn ($query, int $departmentId) => $query->where('department_id', $departmentId))
            ->when($validated['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($validated['assignment'] ?? null, function ($query, string $assignment): void {
                if ($assignment === 'assigned') {
                    $query->whereNotNull('user_id');
                }

                if ($assignment === 'unassigned') {
                    $query->whereNull('user_id');
                }
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->map(fn (Employee $employee) => [
                'id' => $employee->id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'name' => trim("{$employee->first_name} {$employee->last_name}"),
                'initials' => $employee->initials,
                'avatar_url' => $employee->avatar_url,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'address' => $employee->address,
                'department' => $employee->department?->name,
                'department_id' => $employee->department_id,
                'position' => $employee->position,
                'status' => $employee->status,
                'hire_date' => optional($employee->hire_date)->toDateString(),
                'hire_date_human' => optional($employee->hire_date)->format('M d, Y'),
                'user' => $employee->user?->name,
                'user_id' => $employee->user_id,
                'assignment_status' => $employee->user_id ? 'assigned' : 'unassigned',
            ]);

        return response()->json([
            'permissions' => [
                'can_edit_full' => $user?->hasRole('Admin') ?? false,
                'can_assign' => $user?->can('manage employees') ?? false,
                'can_delete' => $user?->hasRole('Admin') ?? false,
                'can_manage_users' => $user?->can('manage users') ?? false,
            ],
            'filters' => [
                'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
                'positions' => collect(config('employee.positions'))->map(fn (string $label, string $value) => ['value' => $value, 'label' => $label])->values(),
                'statuses' => [
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'probationary', 'label' => 'Probationary'],
                    ['value' => 'on_leave', 'label' => 'On Leave'],
                    ['value' => 'inactive', 'label' => 'Inactive'],
                    ['value' => 'resigned', 'label' => 'Resigned'],
                    ['value' => 'terminated', 'label' => 'Terminated'],
                ],
                'assignments' => [
                    ['value' => 'assigned', 'label' => 'Assigned'],
                    ['value' => 'unassigned', 'label' => 'Unassigned'],
                ],
            ],
            'employees' => $employees,
        ]);
    }

    public function store(UpsertEmployeeRequest $request): JsonResponse
    {
        $payload = $request->safe()->except(['avatar']);

        if ($request->hasFile('avatar')) {
            $payload['avatar_path'] = $request->file('avatar')->store('employees/avatars', 'public');
        }

        $employee = Employee::query()->create($payload);

        return response()->json([
            'message' => 'Employee created successfully.',
            'employee_id' => $employee->id,
        ]);
    }

    public function update(UpsertEmployeeRequest $request, Employee $employee): JsonResponse
    {
        $payload = $request->user()?->hasRole('Admin')
            ? $request->safe()->except(['avatar'])
            : $request->safe()->only(['department_id', 'status']);

        if (($request->user()?->hasRole('Admin') ?? false) && $request->hasFile('avatar')) {
            if ($employee->avatar_path) {
                Storage::disk('public')->delete($employee->avatar_path);
            }

            $payload['avatar_path'] = $request->file('avatar')->store('employees/avatars', 'public');
        }

        $employee->update($payload);

        return response()->json([
            'message' => 'Employee updated successfully.',
        ]);
    }

    public function destroy(Employee $employee): JsonResponse
    {
        abort_unless(request()->user()?->hasRole('Admin') ?? false, 403);

        if ($employee->avatar_path) {
            Storage::disk('public')->delete($employee->avatar_path);
        }

        $employee->delete();

        return response()->json([
            'message' => 'Employee deleted successfully.',
        ]);
    }
}
