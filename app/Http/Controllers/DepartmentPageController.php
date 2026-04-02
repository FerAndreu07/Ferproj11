<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentIndexRequest;
use App\Http\Requests\UpsertDepartmentRequest;
use App\Models\Department;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DepartmentPageController extends Controller
{
    public function index(): View
    {
        return view('pages.departments');
    }

    public function data(DepartmentIndexRequest $request): JsonResponse
    {
        $search = $request->validated()['search'] ?? null;

        $departments = Department::query()
            ->withCount('employees')
            ->when($search, fn ($query, string $value) => $query->where('name', 'like', "%{$value}%"))
            ->orderBy('name')
            ->get()
            ->map(fn (Department $department) => [
                'id' => $department->id,
                'name' => $department->name,
                'description' => $department->description,
                'employees_count' => $department->employees_count,
            ]);

        return response()->json([
            'manageable' => $request->user()?->can('manage departments') ?? false,
            'departments' => $departments,
        ]);
    }

    public function store(UpsertDepartmentRequest $request): JsonResponse
    {
        $department = Department::query()->create($request->validated());

        return response()->json([
            'message' => 'Department created successfully.',
            'department_id' => $department->id,
        ]);
    }

    public function update(UpsertDepartmentRequest $request, Department $department): JsonResponse
    {
        $department->update($request->validated());

        return response()->json([
            'message' => 'Department updated successfully.',
        ]);
    }

    public function destroy(Department $department): JsonResponse
    {
        $department->delete();

        return response()->json([
            'message' => 'Department deleted successfully.',
        ]);
    }
}
