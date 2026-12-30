<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHackathonTracksRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $hackathon = $this->route('hackathon');

        if ($user->hasRole('Super Admin')) {
            return true;
        }

        if (!$user->can('hackathons.update')) {
            return false;
        }

        return $hackathon
            && $user->ownedOrganizations()
                ->whereKey($hackathon->organization_id)
                ->exists();
    }

    public function rules(): array
    {
        return [
            'tracks' => ['required', 'array', 'min:1', 'max:30'],

            'tracks.*.name' => [
                'required',
                'string',
                'max:255',
            ],

            'tracks.*.description' => [
                'required',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tracks.required' => 'يجب إضافة مسار واحد على الأقل.',
            'tracks.min' => 'يجب إضافة مسار واحد على الأقل.',
            'tracks.max' => 'الحد الأقصى 30 مسارًا.',

            'tracks.*.name.required' => 'اسم المسار مطلوب.',
            'tracks.*.name.max' => 'اسم المسار طويل جدًا.',

            'tracks.*.description.required' => 'وصف المسار مطلوب.',
        ];
    }
}