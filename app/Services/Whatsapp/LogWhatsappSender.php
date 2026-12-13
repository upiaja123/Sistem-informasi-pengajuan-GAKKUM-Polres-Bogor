<?php

namespace App\Services\Whatsapp;

use App\Contracts\WhatsappSender;
use Illuminate\Support\Facades\Log;

class LogWhatsappSender implements WhatsappSender
{
    public function send(string $phoneNumber, string $message): bool
    {
        Log::info('WhatsApp Verification Message (Local Log Driver)', [
            'to' => $this->maskPhone($phoneNumber),
            'message' => $message,
        ]);

        return true;
    }

    private function maskPhone(string $phone): string
    {
        $len = strlen($phone);

        return $len <= 4 ? str_repeat('*', $len) : str_repeat('*', $len - 4).substr($phone, -4);
    }
}
