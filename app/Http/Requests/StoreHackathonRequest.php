<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHackathonRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user->hasRole('Super Admin')
            || (
                $user->can('hackathons.create')
                && $user->ownedOrganizations()
                    ->where('status', 'approved')
                    ->exists()
            );
    }

    public function rules(): array
    {
        $admin = $this->user()->hasRole('Super Admin');

        return [
            'organization_id' => [
                $admin ? 'required' : 'prohibited',
                'integer',
                Rule::exists('organizations', 'id')
                    ->where('status', 'approved')
                    ->whereNull('deleted_at'),
            ],

            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'type' => ['required', 'string', 'max:255'],
            'field' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'objectives' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'target_participants' => ['required', 'integer', 'min:1'],
            'sponsors_partners' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب.',
            'logo.image' => 'يجب اختيار صورة صحيحة.',
            'logo.max' => 'حجم الشعار لا يتجاوز 2 ميغابايت.',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد البداية أو يساويه.',
            'target_participants.min' => 'يجب أن يكون عدد المشاركين أكبر من صفر.',
        ];
    }
}