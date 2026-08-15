<?php

namespace App\Listeners;

use App\Contracts\NotifiesFamily;
use App\Events\StudentPerformanceAlert;

class NotifyFamilyOfStudentPerformanceAlert
{
    public function __construct(private NotifiesFamily $familyNotifier) {}

    public function handle(StudentPerformanceAlert $event): void
    {
        $evaluation = $event->evaluation->loadMissing(['student.familyContacts', 'scores.category']);
        $average = $evaluation->weighted_average;

        if ($average === null || $average > 50) {
            return;
        }

        $student = $evaluation->student;
        $label = number_format($average, 2);

        $this->familyNotifier->notify(
            $student,
            'Alerta de rendimiento catequístico',
            "El promedio ponderado de {$student->first_name} {$student->last_name} es {$label} (ocupa atención).",
            [
                'evaluation_id' => $evaluation->id,
                'weighted_average' => $average,
                'alert' => 'student_performance',
            ]
        );
    }
}
