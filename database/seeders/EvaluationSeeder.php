<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\EvaluationCriterion;
use App\Models\EvaluationDetail;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');
        $employees = Employee::where('status', 'active')->pluck('id')->toArray();
        $users = User::pluck('id')->toArray();
        $criteria = EvaluationCriterion::all();

        if (empty($employees) || empty($criteria)) {
            return;
        }

        $periods = ['quarterly', 'quarterly', 'quarterly', 'semiannual', 'annual'];
        $ratings = ['excellent', 'good', 'good', 'good', 'average', 'average', 'below_average'];
        $statuses = ['submitted', 'submitted', 'submitted', 'acknowledged', 'completed', 'draft'];

        $strengthsList = [
            'Alta capacidad de análisis y resolución de problemas',
            'Excelente comunicación con el equipo',
            'Gran compromiso con los objetivos del departamento',
            'Proactividad en la mejora de procesos',
            'Liderazgo natural y capacidad de motivar al equipo',
            'Atención al detalle en todas las tareas asignadas',
            'Facilidad para aprender nuevas tecnologías',
            'Excelente relación con clientes internos y externos',
            'Capacidad para trabajar bajo presión',
            'Alta productividad y eficiencia en sus labores',
            'Innovación constante en la forma de trabajar',
            'Excelente trabajo en equipo y colaboración',
            'Puntualidad y responsabilidad demostrada',
            'Gran habilidad para negociar y persuadir',
            'Conocimiento técnico profundo del área',
        ];

        $improvementsList = [
            'Podría mejorar en la gestión del tiempo',
            'Necesita desarrollar habilidades de liderazgo',
            'Debe fortalecer la comunicación escrita',
            'Requiere mayor conocimiento de herramientas tecnológicas',
            'Podría ser más proactivo en la toma de decisiones',
            'Necesita mejorar la documentación de procesos',
            'Debe trabajar en la delegación de tareas',
            'Podría mejorar su puntualidad en reuniones',
            'Requiere mayor orientación al detalle',
            'Necesita desarrollar habilidades de presentación',
            'Podría mejorar la gestión del estrés',
            'Debe fortalecer el trabajo en equipo',
            'Requiere mayor iniciativa en proyectos nuevos',
            'Podría mejorar su capacidad de análisis numérico',
            'Necesita ampliar su conocimiento del negocio',
        ];

        $goalsList = [
            'Completar certificación profesional antes del próximo trimestre',
            'Aumentar la productividad en un 15%',
            'Liderar al menos un proyecto transversal',
            'Mejorar los indicadores de calidad del área',
            'Reducir el tiempo de respuesta a clientes',
            'Capacitar a 2 miembros del equipo en nuevas herramientas',
            'Implementar mejoras en los procesos actuales',
            'Desarrollar un plan de carrera personalizado',
            'Participar en al menos 3 cursos de actualización',
            'Alcanzar los objetivos trimestrales del departamento',
            'Mejorar la comunicación interdepartamental',
            'Automatizar procesos repetitivos del área',
            'Mantener un promedio de calificación superior a 90',
            'Reducir quejas de clientes en un 20%',
            'Contribuir a la documentación de mejores prácticas',
        ];

        $commentsList = [
            'Ha demostrado un desempeño consistente durante el período',
            'Muestra una mejora notable respecto a la evaluación anterior',
            'Cumple con las expectativas del puesto satisfactoriamente',
            'Ha superado los objetivos establecidos para el período',
            'Requiere apoyo adicional en algunas áreas específicas',
            'Es un miembro valioso del equipo y contribuye positivamente',
            'Ha mostrado gran adaptabilidad a los cambios recientes',
            'Su desempeño ha sido ejemplar en situaciones difíciles',
            'Necesita enfocarse más en los objetivos prioritarios',
            'Ha demostrado capacidad para resolver problemas complejos',
        ];

        $evaluationCount = 0;

        for ($i = 0; $i < 350 && $evaluationCount < 300; $i++) {
            $employeeId = $employees[array_rand($employees)];
            $evaluatorId = !empty($users) ? $users[array_rand($users)] : null;

            $period = $periods[array_rand($periods)];

            $evalDate = match ($period) {
                'monthly' => Carbon::createFromTimestamp(mt_rand(
                    Carbon::now()->subMonths(3)->timestamp, Carbon::now()->timestamp
                )),
                'quarterly' => Carbon::createFromTimestamp(mt_rand(
                    Carbon::now()->subMonths(9)->timestamp, Carbon::now()->timestamp
                )),
                'semiannual' => Carbon::createFromTimestamp(mt_rand(
                    Carbon::now()->subMonths(12)->timestamp, Carbon::now()->timestamp
                )),
                'annual' => Carbon::createFromTimestamp(mt_rand(
                    Carbon::now()->subMonths(15)->timestamp, Carbon::now()->subMonth()->timestamp
                )),
                default => Carbon::now(),
            };

            $totalWeightedScore = 0;
            $totalWeight = 0;

            $existingEval = Evaluation::where('employee_id', $employeeId)
                ->where('evaluation_date', $evalDate->format('Y-m-d'))
                ->first();
            if ($existingEval) {
                continue;
            }

            $code = 'EVAL-' . strtoupper(substr(md5(uniqid()), 0, 10));
            $status = $statuses[array_rand($statuses)];

            $eval = Evaluation::create([
                'code' => $code,
                'employee_id' => $employeeId,
                'evaluator_id' => $evaluatorId,
                'evaluation_date' => $evalDate->format('Y-m-d'),
                'period' => $period,
                'overall_score' => 0,
                'rating' => null,
                'strengths' => $strengthsList[array_rand($strengthsList)],
                'areas_for_improvement' => $improvementsList[array_rand($improvementsList)],
                'goals' => $goalsList[array_rand($goalsList)],
                'notes' => $commentsList[array_rand($commentsList)],
                'status' => $status,
            ]);

            $detailScores = [];
            foreach ($criteria as $criterion) {
                $score = round(mt_rand(50, 100) + mt_rand(0, 99) / 100, 2);
                if ($score > $criterion->max_score) {
                    $score = $criterion->max_score;
                }

                EvaluationDetail::create([
                    'evaluation_id' => $eval->id,
                    'criteria_id' => $criterion->id,
                    'score' => $score,
                    'comments' => $commentsList[array_rand($commentsList)],
                ]);

                $detailScores[] = [
                    'score' => $score,
                    'weight' => $criterion->weight,
                ];
                $totalWeightedScore += $score * $criterion->weight;
                $totalWeight += $criterion->weight;
            }

            $overallScore = $totalWeight > 0 ? round($totalWeightedScore / $totalWeight, 2) : 0;
            $rating = $overallScore >= 90 ? 'excellent' : ($overallScore >= 75 ? 'good' : ($overallScore >= 60 ? 'average' : ($overallScore >= 40 ? 'below_average' : 'poor')));

            $eval->update([
                'overall_score' => $overallScore,
                'rating' => $rating,
            ]);

            $evaluationCount++;
        }
    }
}
