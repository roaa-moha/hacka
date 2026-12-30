<?php

namespace Database\Factories;

use App\Models\Hackathon;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

class HackathonFactory extends Factory
{
    protected $model = Hackathon::class;

    public function definition(): array
    {
        $start = now()->addDays(60);
        $end = $start->copy()->addDays(3);

        return [
            'organization_id' => Organization::where('status', 'approved')
                ->inRandomOrder()
                ->firstOrFail()
                ->id,

            'name' => fake()->randomElement([
                'هاكاثون الابتكار الرقمي',
                'هاكاثون الذكاء الاصطناعي',
                'هاكاثون الحلول الصحية',
                'هاكاثون ريادة الأعمال',
            ]),

            'type' => 'هاكاثون تقني وبرمجي',

            'field' => 'التكنولوجيا والتحول الرقمي',

            'description' => 'هاكاثون لتطوير حلول مبتكرة.',

            'objectives' => 'تشجيع الابتكار والعمل الجماعي.',

            'location' => 'طرابلس - ليبيا',

            'start_date' => $start,
            'end_date' => $end,

            'target_participants' => 100,

            'sponsors_partners' => 'شركات ومؤسسات تقنية',

            // الجوائز JSON
            'prizes' => [
                [
                    'position' => 1,
                    'description' => '10000 دينار ليبي',
                ],
                [
                    'position' => 2,
                    'description' => '5000 دينار ليبي',
                ],
                [
                    'position' => 3,
                    'description' => 'أجهزة إلكترونية',
                ],
            ],

            // شروط المشاركة
            'target_audience' => ['طلاب', 'خريجون'],

            'min_age' => 18,
            'max_age' => 35,

            'target_majors' => [
                'علوم الحاسوب',
                'الهندسة',
            ],

            'min_team_members' => 2,
            'max_team_members' => 5,

            'additional_conditions' => 'الالتزام بالحضور والمشاركة.',

            'require_project_idea' => true,

            'status' => 'draft',
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Hackathon $hackathon) {

            // المسارات
            $hackathon->tracks()->createMany([
                [
                    'name' => 'الذكاء الاصطناعي',
                    'description' => 'تطوير حلول ذكية',
                ],
                [
                    'name' => 'تطوير التطبيقات',
                    'description' => 'بناء تطبيقات مبتكرة',
                ],
            ]);

            // المراحل الزمنية
            $start = $hackathon->start_date;

            $hackathon->phases()->createMany([
                [
                    'phase_key' => 'registration',
                    'start_date' => $start->copy()->subDays(30),
                    'end_date' => $start->copy()->subDays(15),
                ],
                [
                    'phase_key' => 'screening',
                    'start_date' => $start->copy()->subDays(14),
                    'end_date' => $start->copy()->subDays(7),
                ],
                [
                    'phase_key' => 'mentoring',
                    'start_date' => $start->copy(),
                    'end_date' => $start->copy()->addDay(),
                ],
                [
                    'phase_key' => 'training',
                    'start_date' => $start->copy(),
                    'end_date' => $start->copy()->addDay(),
                    'is_enabled' => true,
                ],
                [
                    'phase_key' => 'judging',
                    'start_date' => $start->copy()->addDays(2),
                    'end_date' => $start->copy()->addDays(2),
                ],
                [
                    'phase_key' => 'closing',
                    'start_date' => $start->copy()->addDays(3),
                    'end_date' => $start->copy()->addDays(3),
                ],
            ]);

            // الأسئلة الإضافية
            $hackathon->formFields()->createMany([
                [
                    'label' => 'ما مستوى خبرتك في البرمجة؟',
                    'type' => 'select',
                    'options' => ['مبتدئ', 'متوسط', 'متقدم'],
                    'is_required' => true,
                    'sort_order' => 1,
                ],
                [
                    'label' => 'رابط GitHub',
                    'type' => 'url',
                    'is_required' => false,
                    'sort_order' => 2,
                ],
            ]);
        });
    }
}