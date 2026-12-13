<?php

namespace App\Contracts;

interface WhatsappSender
{
    /**
     * Send a text message to a WhatsApp phone number.
     */
    public function send(string $phoneNumber, string $message): bool;
}
