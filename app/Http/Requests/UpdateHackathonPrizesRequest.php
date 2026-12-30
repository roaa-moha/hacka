<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHackathonPrizesRequest extends FormRequest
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
            'prizes' => ['required', 'array', 'min:1', 'max:20'],

            'prizes.*.description' => [
                'required',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'prizes.required' => 'يجب إضافة جائزة واحدة على الأقل.',
            'prizes.min' => 'يجب إضافة جائزة واحدة على الأقل.',
            'prizes.max' => 'الحد الأقصى 20 جائزة.',

            'prizes.*.description.required' =>
                'وصف الجائزة مطلوب.',

            'prizes.*.description.max' =>
                'وصف الجائزة طويل جدًا.',
        ];
    }
}