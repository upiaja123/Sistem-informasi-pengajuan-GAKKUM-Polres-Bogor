<?php

namespace App\Services\Whatsapp;

use App\Contracts\WhatsappSender;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HttpGatewayWhatsappSender implements WhatsappSender
{
    public function send(string $phoneNumber, string $message): bool
    {
        $endpoint = (string) config('lantas.whatsapp_endpoint');
        $token = (string) config('lantas.whatsapp_token');

        if ($endpoint === '' || $token === '') {
            Log::warning('WhatsApp gateway tidak dikonfigurasi (endpoint/token kosong).');

            return false;
        }

        $normalizedPhone = preg_replace('/\D+/', '', $phoneNumber) ?? '';
        if (str_starts_with($normalizedPhone, '0')) {
            $normalizedPhone = '62'.substr($normalizedPhone, 1);
        } elseif (str_starts_with($normalizedPhone, '8')) {
            $normalizedPhone = '62'.$normalizedPhone;
        }

        if ($normalizedPhone === '') {
            Log::warning('Nomor WhatsApp tujuan tidak valid.');

            return false;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post($endpoint, [
                    'target' => $normalizedPhone,
                    'message' => $message,
                ]);
        } catch (\Throwable $e) {
            Log::error('Koneksi ke gateway WhatsApp gagal.', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }

        if (! $response->successful()) {
            Log::error('Gagal mengirim pesan WhatsApp melalui gateway.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        $json = $response->json();
        if (is_array($json) && array_key_exists('status', $json) && $json['status'] !== true) {
            Log::error('Gateway WhatsApp menolak pengiriman pesan.', [
                'reason' => $json['reason'] ?? 'unknown',
                'response' => $json,
            ]);

            return false;
        }

        return true;
    }
}
