<?php

namespace Database\Seeders;

use App\Models\EvaluationCriterion;
use Illuminate\Database\Seeder;

class EvaluationCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            [
                'code' => 'WRK_QUAL',
                'name' => 'Work Quality',
                'description' => 'Accuracy, thoroughness, and quality of work output',
                'max_score' => 100,
                'weight' => 0.15,
                'is_active' => true,
            ],
            [
                'code' => 'PRODCTVTY',
                'name' => 'Productivity',
                'description' => 'Volume of work produced and efficiency in completing tasks',
                'max_score' => 100,
                'weight' => 0.15,
                'is_active' => true,
            ],
            [
                'code' => 'PUNCTUAL',
                'name' => 'Punctuality',
                'description' => 'Attendance, timeliness, and adherence to work schedule',
                'max_score' => 100,
                'weight' => 0.10,
                'is_active' => true,
            ],
            [
                'code' => 'TEAMWORK',
                'name' => 'Teamwork',
                'description' => 'Collaboration with colleagues and contribution to team goals',
                'max_score' => 100,
                'weight' => 0.12,
                'is_active' => true,
            ],
            [
                'code' => 'COMMUNIC',
                'name' => 'Communication',
                'description' => 'Clarity and effectiveness of verbal and written communication',
                'max_score' => 100,
                'weight' => 0.10,
                'is_active' => true,
            ],
            [
                'code' => 'INITIATIV',
                'name' => 'Initiative',
                'description' => 'Proactiveness, self-motivation, and willingness to take on challenges',
                'max_score' => 100,
                'weight' => 0.10,
                'is_active' => true,
            ],
            [
                'code' => 'PROB_SOLV',
                'name' => 'Problem Solving',
                'description' => 'Ability to identify issues and develop effective solutions',
                'max_score' => 100,
                'weight' => 0.10,
                'is_active' => true,
            ],
            [
                'code' => 'LEADERSHP',
                'name' => 'Leadership',
                'description' => 'Ability to guide, mentor, and influence others positively',
                'max_score' => 100,
                'weight' => 0.08,
                'is_active' => true,
            ],
            [
                'code' => 'CUST_FOC',
                'name' => 'Customer Focus',
                'description' => 'Attention to customer needs and commitment to service quality',
                'max_score' => 100,
                'weight' => 0.05,
                'is_active' => true,
            ],
            [
                'code' => 'ADAPTABL',
                'name' => 'Adaptability',
                'description' => 'Flexibility and ability to adjust to changing circumstances',
                'max_score' => 100,
                'weight' => 0.05,
                'is_active' => true,
            ],
        ];

        foreach ($criteria as $c) {
            EvaluationCriterion::firstOrCreate(['code' => $c['code']], $c);
        }
    }
}
