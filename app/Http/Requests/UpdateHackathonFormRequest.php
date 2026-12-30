<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHackathonFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $hackathon = $this->route('hackathon');

        if (!$hackathon || $hackathon->status !== 'draft') {
            return false;
        }

        if ($user->hasRole('Super Admin')) {
            return true;
        }

        return $user->can('hackathons.update')
            && $user->ownedOrganizations()
                ->whereKey($hackathon->organization_id)
                ->exists();
    }

    public function rules(): array
    {
        $hackathon = $this->route('hackathon');

        return [
            'require_project_idea' => [
                'required',
                'boolean',
            ],

            'fields' => ['sometimes', 'array', 'max:10'],

            'fields.*.id' => [
                'nullable',
                'integer',
                Rule::exists('hackathon_form_fields', 'id')
                    ->where('hackathon_id', $hackathon->id),
            ],

            'fields.*.label' => [
                'required',
                'string',
                'max:255',
            ],

            'fields.*.type' => [
                'required',
                Rule::in(['text', 'textarea']),
            ],

            'fields.*.is_required' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب.',
            'fields.max' => 'الحد الأقصى 10 أسئلة إضافية.',
            'fields.*.label.required' => 'اكتبي نص السؤال.',
            'fields.*.id.exists' => 'أحد الحقول غير تابع لهذا الهاكاثون.',
        ];
    }
}