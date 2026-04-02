<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return $this->user()?->hasRole('Admin') ?? false;
        }

        return $this->user()?->can('manage employees') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;
        $isUpdating = $employeeId !== null;
        $isAdmin = $this->user()?->hasRole('Admin') ?? false;

        if ($isUpdating && ! $isAdmin) {
            return [
                'department_id' => ['required', 'integer', 'exists:departments,id'],
                'status' => ['required', 'string', 'in:active,probationary,on_leave,inactive,resigned,terminated'],
            ];
        }

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employeeId)],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'position' => ['required', Rule::in(array_keys(config('employee.positions')))],
            'hire_date' => ['required', 'date'],
            'status' => ['required', 'string', 'in:active,probationary,on_leave,inactive,resigned,terminated'],
            'department_id' => [
                Rule::requiredIf($isUpdating),
                'nullable',
                'integer',
                'exists:departments,id',
            ],
        ];
    }
}
