<?php

namespace App\Services\Notifications;

use App\Contracts\NotifiesFamily;
use App\Models\Student;
use RuntimeException;

/**
 * Contract-ready stub for WhatsApp Cloud API.
 * Production WhatsApp delivery is deferred; bind this when credentials exist.
 */
class WhatsAppCloudFamilyNotifier implements NotifiesFamily
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function notify(Student $student, string $subject, string $message, array $context = []): void
    {
        throw new RuntimeException(
            'WhatsApp Cloud API notifier is deferred. Configure credentials and bind WhatsAppCloudFamilyNotifier when ready.'
        );
    }
}
