<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterOrganizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'type' => [
                'required',
                Rule::in([
                    'university',
                    'company',
                    'government',
                    'nonprofit',
                    'other',
                ]),
            ],

            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الشركة مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقاً.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'type.required' => 'نوع الجهة مطلوب.',
            'type.in' => 'نوع الجهة غير صحيح.',
            'website.url' => 'رابط الموقع غير صحيح.',
            'logo.image' => 'الشعار يجب أن يكون صورة.',
            'logo.max' => 'حجم الشعار يجب ألا يتجاوز 2 ميجابايت.',
            'document.required' => 'المستند الرسمي مطلوب.',
            'document.mimes' => 'المستند يجب أن يكون PDF أو صورة.',
            'document.max' => 'حجم المستند يجب ألا يتجاوز 5 ميجابايت.',
        ];
    }
}
