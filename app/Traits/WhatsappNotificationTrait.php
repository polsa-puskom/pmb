<?php

namespace App\Traits;

use App\Services\WhatsappService;

trait WhatsappNotificationTrait
{
    public function whatsappNotification(string $recipient, string $message = '', $file = null): bool
    {
        if ($file !== null) {
            return WhatsappService::kirimDenganFile($recipient, $message, $file);
        }

        return WhatsappService::kirim($recipient, $message);
    }
}
