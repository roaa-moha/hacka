<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateHackathonPhasesRequest extends FormRequest
{
    private const PHASES = [
        'registration',
        'screening',
        'mentoring',
        'training',
        'judging',
        'closing',
    ];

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
        $rules = [
            'phases' => ['required', 'array', 'size:6'],
            'phases.training.is_enabled' => ['required', 'boolean'],
        ];

        foreach (self::PHASES as $key) {
            $rules["phases.$key"] = ['required', 'array'];

            if ($key === 'training') {
                $rules["phases.$key.start_date"] = [
                    'nullable', 'date_format:Y-m-d',
                ];

                $rules["phases.$key.end_date"] = [
                    'nullable', 'date_format:Y-m-d',
                ];
            } else {
                $rules["phases.$key.start_date"] = [
                    'required', 'date_format:Y-m-d',
                ];

                $rules["phases.$key.end_date"] = [
                    'required', 'date_format:Y-m-d',
                ];
            }
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $phases = $this->input('phases', []);

            foreach (self::PHASES as $key) {
                $phase = $phases[$key];

                if (
                    $key === 'training'
                    && !(bool) $phase['is_enabled']
                ) {
                    continue;
                }

                if (
                    empty($phase['start_date'])
                    || empty($phase['end_date'])
                ) {
                    $validator->errors()->add(
                        "phases.$key.start_date",
                        'يجب إدخال تاريخ البداية والنهاية.'
                    );

                    continue;
                }

                if ($phase['end_date'] < $phase['start_date']) {
                    $validator->errors()->add(
                        "phases.$key.end_date",
                        'تاريخ النهاية يجب ألا يسبق تاريخ البداية.'
                    );
                }
            }

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // التسجيل ثم الفرز ثم الإرشاد
            $this->checkOrder(
                $validator,
                $phases,
                'registration',
                'screening'
            );

            $this->checkOrder(
                $validator,
                $phases,
                'screening',
                'mentoring'
            );

            // التحكيم بعد الإرشاد
            $this->checkOrder(
                $validator,
                $phases,
                'mentoring',
                'judging'
            );

            // الختام بعد التحكيم
            $this->checkOrder(
                $validator,
                $phases,
                'judging',
                'closing'
            );

            // التدريب اختياري ويمكن أن يتداخل مع الإرشاد
            if ((bool) $phases['training']['is_enabled']) {

                $this->checkOrder(
                    $validator,
                    $phases,
                    'screening',
                    'training'
                );

                $this->checkOrder(
                    $validator,
                    $phases,
                    'training',
                    'judging'
                );
            }
        });
    }

    private function checkOrder(
        Validator $validator,
        array $phases,
        string $before,
        string $after
    ): void {
        if (
            $phases[$after]['start_date']
            < $phases[$before]['end_date']
        ) {
            $validator->errors()->add(
                "phases.$after.start_date",
                'يجب ترتيب مراحل الهاكاثون زمنيًا بشكل صحيح.'
            );
        }
    }

    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب.',
            'date_format' => 'صيغة التاريخ غير صحيحة.',
            'phases.size' => 'يجب إرسال المراحل الست جميعها.',
        ];
    }
}