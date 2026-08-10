<?php

namespace App\Contracts;

use App\Models\Student;

interface NotifiesFamily
{
    /**
     * Notify the family contacts of a student (email/log stub; WhatsApp deferred).
     *
     * @param  array<string, mixed>  $context
     */
    public function notify(Student $student, string $subject, string $message, array $context = []): void;
}
