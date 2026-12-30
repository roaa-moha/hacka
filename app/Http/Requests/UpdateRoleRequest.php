<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('roles.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',

                Rule::unique('roles')
                    ->where('guard_name', 'web')
                    ->ignore($this->route('role')->id),
            ],

            'permissions' => ['nullable', 'array'],

            'permissions.*' => [
                'integer',
                'distinct',
                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الدور مطلوب.',
            'name.unique' => 'اسم الدور موجود مسبقاً.',
            'permissions.array' => 'الصلاحيات غير صحيحة.',
            'permissions.*.exists' => 'الصلاحية غير موجودة.',
        ];
    }
}