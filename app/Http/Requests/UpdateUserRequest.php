<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.update') ?? false;
    }

    public function rules(): array
    {
        $user = $this->route('user');

        $isOwnAccount = $user->id === $this->user()->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female']),
            ],

            'age' => [
                'nullable',
                'integer',
                'between:1,120',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => [
                $isOwnAccount ? 'nullable' : 'required',
                Rule::in(['active', 'inactive', 'suspended']),
            ],

            'role_ids' => [
                $isOwnAccount ? 'nullable' : 'required',
                'array',
                'min:1',
            ],

            'role_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('roles', 'id')->where('guard_name', 'web'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المستخدم مطلوب.',

            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقاً.',

            'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',

            'phone.max' => 'رقم الهاتف طويل جداً.',

            'gender.in' => 'الجنس المحدد غير صحيح.',

            'age.integer' => 'العمر يجب أن يكون رقماً.',
            'age.between' => 'العمر يجب أن يكون بين 1 و120.',

            'avatar.image' => 'الملف يجب أن يكون صورة.',
            'avatar.mimes' => 'الصورة يجب أن تكون JPG أو PNG أو WEBP.',
            'avatar.max' => 'الصورة يجب ألا تتجاوز 2 ميجابايت.',

            'status.required' => 'حالة الحساب مطلوبة.',
            'status.in' => 'حالة الحساب غير صحيحة.',

            'role_ids.required' => 'اختاري دوراً واحداً على الأقل.',
            'role_ids.min' => 'اختاري دوراً واحداً على الأقل.',
            'role_ids.*.exists' => 'أحد الأدوار المحددة غير موجود.',
        ];
    }
}