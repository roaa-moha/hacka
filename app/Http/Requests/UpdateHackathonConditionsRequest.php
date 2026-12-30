<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHackathonConditionsRequest extends FormRequest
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
            // الفئات المستهدفة نص عادي
            'target_audience' => [
                'required',
                'string',
                'max:255',
            ],

            // العمر
            'min_age' => ['required', 'integer', 'min:1'],
            'max_age' => ['required', 'integer', 'gte:min_age'],

            // التخصصات المستهدفة JSON
            'target_majors' => [
                'required',
                'array',
                'min:1',
                'max:30',
            ],

            'target_majors.*' => [
                'required',
                'string',
                'max:255',
                'distinct',
            ],

            // عدد أعضاء الفريق
            'min_team_members' => [
                'required',
                'integer',
                'min:2',
            ],

            'max_team_members' => [
                'required',
                'integer',
                'gte:min_team_members',
            ],

            // شروط إضافية
            'additional_conditions' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب.',
            'target_audience.max' => 'الفئات المستهدفة طويلة جدًا.',

            'target_majors.min' => 'أضيفي تخصصًا واحدًا على الأقل.',
            'target_majors.max' => 'الحد الأقصى 30 تخصصًا.',
            'target_majors.*.required' => 'اسم التخصص مطلوب.',
            'target_majors.*.distinct' => 'لا يمكن تكرار نفس التخصص.',

            'max_age.gte' => 'الحد الأقصى للعمر يجب ألا يقل عن الحد الأدنى.',
            'max_team_members.gte' => 'الحد الأقصى للفريق يجب ألا يقل عن الحد الأدنى.',
            'min_team_members.min' => 'الحد الأدنى للفريق عضوان.',
        ];
    }
}