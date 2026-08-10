<?php

namespace App\Services\Notifications;

use App\Contracts\NotifiesFamily;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LogFamilyNotifier implements NotifiesFamily
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function notify(Student $student, string $subject, string $message, array $context = []): void
    {
        $contacts = $student->relationLoaded('familyContacts')
            ? $student->familyContacts
            : $student->familyContacts()->where('is_active', true)->get();

        $recipients = $contacts
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();

        Log::info('family_notification', [
            'channel' => 'log_mail_stub',
            'student_id' => $student->id,
            'subject' => $subject,
            'message' => $message,
            'recipients' => $recipients,
            'context' => $context,
        ]);

        foreach ($recipients as $email) {
            Mail::raw($message, function ($mail) use ($email, $subject): void {
                $mail->to($email)->subject($subject);
            });
        }
    }
}
