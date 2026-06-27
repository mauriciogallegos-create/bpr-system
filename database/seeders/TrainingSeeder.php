<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Training;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');
        $employees = Employee::where('status', 'active')->pluck('id')->toArray();
        $users = User::pluck('id')->toArray();

        if (empty($employees)) {
            return;
        }

        $trainingsData = [
            ['name' => 'Liderazgo y Gestión de Equipos', 'type' => 'workshop', 'provider' => 'Liderazgo Corporativo S.A.', 'duration' => 16],
            ['name' => 'Excel Avanzado para RH', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 8],
            ['name' => 'Seguridad en el Trabajo', 'type' => 'online', 'provider' => 'Seguridad Laboral MX', 'duration' => 4],
            ['name' => 'Atención al Cliente de Excelencia', 'type' => 'workshop', 'provider' => 'CustomerFirst Consulting', 'duration' => 12],
            ['name' => 'Inteligencia Emocional', 'type' => 'workshop', 'provider' => 'Desarrollo Personal Integral', 'duration' => 8],
            ['name' => 'Gestión del Tiempo y Productividad', 'type' => 'online', 'provider' => 'Productividad Efectiva', 'duration' => 6],
            ['name' => 'Certificación en ISO 9001:2025', 'type' => 'external', 'provider' => 'ISO Certificación Global', 'duration' => 24],
            ['name' => 'Inglés de Negocios Nivel Intermedio', 'type' => 'online', 'provider' => 'Idiomas Globales', 'duration' => 40],
            ['name' => 'Primeros Auxilios Básicos', 'type' => 'workshop', 'provider' => 'Cruz Roja Mexicana', 'duration' => 8],
            ['name' => 'Resolución de Conflictos', 'type' => 'workshop', 'provider' => 'Mediación Profesional S.C.', 'duration' => 8],
            ['name' => 'SQL y Bases de Datos', 'type' => 'internal', 'provider' => 'BPR IT Academy', 'duration' => 16],
            ['name' => 'Oratoria y Presentaciones Efectivas', 'type' => 'workshop', 'provider' => 'Comunicación Total', 'duration' => 12],
            ['name' => 'SAP HR Module', 'type' => 'external', 'provider' => 'SAP Training Latinoamérica', 'duration' => 32],
            ['name' => 'Diversidad e Inclusión Laboral', 'type' => 'online', 'provider' => 'Inclusión Laboral MX', 'duration' => 4],
            ['name' => 'Negociación Efectiva', 'type' => 'workshop', 'provider' => 'Negocios Globales', 'duration' => 12],
            ['name' => 'Manejo del Estrés Laboral', 'type' => 'online', 'provider' => 'Bienestar Integral', 'duration' => 4],
            ['name' => 'Git y Control de Versiones', 'type' => 'internal', 'provider' => 'BPR IT Academy', 'duration' => 8],
            ['name' => 'Reclutamiento 4.0', 'type' => 'seminar', 'provider' => 'Talento Digital', 'duration' => 6],
            ['name' => 'Ley Federal del Trabajo Actualización', 'type' => 'seminar', 'provider' => 'Bufete Jurídico Laboral', 'duration' => 8],
            ['name' => 'Administración de Nómina', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 12],
            ['name' => 'Habilidades de Coaching', 'type' => 'workshop', 'provider' => 'Coaching Profesional MX', 'duration' => 16],
            ['name' => 'Ciberseguridad para Usuarios', 'type' => 'online', 'provider' => 'SecureTech', 'duration' => 4],
            ['name' => 'Técnicas de Ventas Avanzadas', 'type' => 'workshop', 'provider' => 'Ventas Exitosas S.A.', 'duration' => 16],
            ['name' => 'Análisis de Datos con Power BI', 'type' => 'workshop', 'provider' => 'Data Analytics MX', 'duration' => 16],
            ['name' => 'Innovación y Creatividad', 'type' => 'workshop', 'provider' => 'Innovación Corporativa', 'duration' => 8],
            ['name' => 'Finanzas para No Financieros', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 12],
            ['name' => 'ETL y Data Warehousing', 'type' => 'external', 'provider' => 'Data Engineering Institute', 'duration' => 24],
            ['name' => 'Servicio al Cliente Telefónico', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 8],
            ['name' => 'Metodologías Ágiles (Scrum)', 'type' => 'workshop', 'provider' => 'Agile Partners', 'duration' => 16],
            ['name' => 'Evaluación del Desempeño 360', 'type' => 'seminar', 'provider' => 'RH Estratégico', 'duration' => 6],
            ['name' => 'Contabilidad para RH', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 8],
            ['name' => 'Marketing Digital y Redes Sociales', 'type' => 'online', 'provider' => 'Digital Marketing Pro', 'duration' => 12],
            ['name' => 'Logística y Cadena de Suministro', 'type' => 'workshop', 'provider' => 'Supply Chain Solutions', 'duration' => 16],
            ['name' => 'Liderazgo Femenino', 'type' => 'workshop', 'provider' => 'Mujeres Líderes MX', 'duration' => 8],
            ['name' => 'Interpretación de Estados Financieros', 'type' => 'seminar', 'provider' => 'Financial Education Group', 'duration' => 8],
            ['name' => 'Mejora Continua (Kaizen)', 'type' => 'workshop', 'provider' => 'Kaizen Institute MX', 'duration' => 12],
            ['name' => 'Photoshop y Diseño Gráfico', 'type' => 'online', 'provider' => 'Diseño Digital Academy', 'duration' => 20],
            ['name' => 'Gestión de Proyectos PMI', 'type' => 'external', 'provider' => 'PMI México', 'duration' => 24],
            ['name' => 'Compliance y Ética Empresarial', 'type' => 'seminar', 'provider' => 'Compliance Advisors', 'duration' => 6],
            ['name' => 'PowerPoint Presentaciones Profesionales', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 4],
            ['name' => 'JavaScript Moderno (ES6+)', 'type' => 'online', 'provider' => 'Dev Academy', 'duration' => 24],
            ['name' => 'Protocolo Empresarial', 'type' => 'workshop', 'provider' => 'Etiqueta Corporativa', 'duration' => 4],
            ['name' => 'Machine Learning Introductorio', 'type' => 'seminar', 'provider' => 'AI Institute', 'duration' => 8],
            ['name' => 'Branding Personal', 'type' => 'online', 'provider' => 'Marca Personal MX', 'duration' => 6],
            ['name' => 'Responsabilidad Social Empresarial', 'type' => 'seminar', 'provider' => 'RSE México', 'duration' => 4],
            ['name' => 'Auditoría Interna de Calidad', 'type' => 'external', 'provider' => 'Quality Audit Group', 'duration' => 16],
            ['name' => 'Redacción Corporativa Profesional', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 8],
            ['name' => 'Big Data y Analítica', 'type' => 'workshop', 'provider' => 'Big Data Solutions', 'duration' => 16],
            ['name' => 'Mindfulness en el Trabajo', 'type' => 'workshop', 'provider' => 'Bienestar Organizacional', 'duration' => 4],
            ['name' => 'Inducción Corporativa BPR', 'type' => 'internal', 'provider' => 'BPR Capacitación Interna', 'duration' => 8],
        ];

        $trainingStatuses = ['completed', 'completed', 'completed', 'in_progress', 'planned', 'cancelled'];
        $enrollStatuses = ['completed', 'completed', 'completed', 'completed', 'enrolled', 'in_progress', 'failed', 'dropped'];
        $feedbacks = [
            'Excelente capacitación, muy recomendable',
            'El instructor dominaba muy bien el tema',
            'Material didáctico de gran calidad',
            'Curso muy práctico y aplicable al día a día',
            'Buena organización y contenido relevante',
            'El curso superó mis expectativas',
            'Podría mejorar la parte práctica',
            'Muy buen contenido pero muy intensivo',
            'Aprendí habilidades que ya estoy aplicando',
            'El ritmo fue adecuado para todos los niveles',
        ];

        $locations = [
            'Sala de Capacitación 1 - HQ',
            'Sala de Capacitación 2 - HQ',
            'Auditorio Principal - HQ',
            'Sala de Juntas Ejecutivas - HQ',
            'Centro de Convenciones Santa Fe',
            'Hotel Marriott Ciudad de México',
            'Plataforma Virtual Zoom',
            'Plataforma Virtual Teams',
            'Instalaciones del proveedor',
            'Sala de Capacitación - Norte',
        ];

        $trainingCount = 0;

        foreach ($trainingsData as $index => $tData) {
            if ($trainingCount >= 50) {
                break;
            }

            $code = 'TRN' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            $startDate = Carbon::createFromTimestamp(mt_rand(
                Carbon::now()->subMonths(8)->timestamp,
                Carbon::now()->addMonths(2)->timestamp
            ));
            $durationHours = $tData['duration'];
            $status = $trainingStatuses[array_rand($trainingStatuses)];

            if ($status === 'completed') {
                $endDate = $startDate->copy()->addDays((int)ceil($durationHours / 4));
            } elseif ($status === 'in_progress') {
                $endDate = $startDate->copy()->addDays((int)ceil($durationHours / 4));
            } elseif ($status === 'planned') {
                $endDate = $startDate->copy()->addDays((int)ceil($durationHours / 4));
            } else {
                $endDate = $startDate->copy()->addDays((int)ceil($durationHours / 4));
            }

            try {
                $training = Training::create([
                    'code' => $code,
                    'name' => $tData['name'],
                    'description' => 'Capacitación: ' . $tData['name'] . ' impartido por ' . ($tData['provider'] ?? 'Proveedor externo'),
                    'objectives' => 'Al finalizar el curso, los participantes podrán aplicar los conocimientos adquiridos en ' . $tData['name'],
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'duration_hours' => $durationHours,
                    'type' => $tData['type'],
                    'provider' => $tData['provider'],
                    'location' => $locations[array_rand($locations)],
                    'cost' => $durationHours * mt_rand(150, 600),
                    'status' => $status,
                    'created_by' => !empty($users) ? $users[array_rand($users)] : null,
                ]);

                $numEmployees = mt_rand(3, 10);
                $enrolledEmployees = (array)array_rand(array_flip($employees), min($numEmployees, count($employees)));

                foreach ($enrolledEmployees as $empId) {
                    $enrollStatus = $enrollStatuses[array_rand($enrollStatuses)];
                    $score = null;
                    $feedback = null;
                    $completedAt = null;

                    if (in_array($enrollStatus, ['completed', 'failed'])) {
                        $score = $enrollStatus === 'completed' ? round(mt_rand(60, 100) + mt_rand(0, 99) / 100, 2) : round(mt_rand(10, 59) + mt_rand(0, 99) / 100, 2);
                        $feedback = $enrollStatus === 'completed' ? $feedbacks[array_rand($feedbacks)] : 'No logró completar satisfactoriamente';
                        $completedAt = $endDate->copy()->addDays(mt_rand(0, 5))->format('Y-m-d');
                    }

                    try {
                        $training->employees()->attach($empId, [
                            'status' => $enrollStatus,
                            'score' => $score,
                            'feedback' => $feedback,
                            'completed_at' => $completedAt,
                        ]);
                    } catch (\Exception $e) {
                        continue;
                    }
                }

                $trainingCount++;
            } catch (\Exception $e) {
                continue;
            }
        }
    }
}
