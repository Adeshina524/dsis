<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TermiiSmsService
{
    public function send(string $toPhone, string $message): bool
    {
        $apiKey = config('services.termii.api_key');
        $senderId = config('services.termii.sender_id');

        if (! $apiKey) {
            Log::warning('Termii API key not configured; SMS not sent.', ['to' => $toPhone]);
            return false;
        }

        try {
            $response = Http::post('https://api.ng.termii.com/api/sms/send', [
                'api_key' => $apiKey,
                'to' => $toPhone,
                'from' => $senderId,
                'sms' => $message,
                'type' => 'plain',
                'channel' => 'generic',
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Termii SMS dispatch failed: '.$e->getMessage());
            return false;
        }
    }
}