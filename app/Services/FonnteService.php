<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class FonnteService
{
    public function send(string $target, string $message): array
    {
        $token = config('services.fonnte.token');

        if (!$token) {
            throw new RuntimeException('Token Fonnte belum dikonfigurasi.');
        }

        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $token,
            ])
            ->timeout(30)
            ->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '0',
                'connectOnly' => true,
            ]);

        $body = $response->json();

        if (!is_array($body)) {
            $body = [
                'raw_response' => $response->body(),
            ];
        }

        $accepted = $response->successful()
            && (bool) ($body['status'] ?? $body['Status'] ?? false);

        if (!$accepted) {
            return [
                'success' => false,
                'response' => $body,
                'message' => $body['reason'] ?? 'Fonnte menolak permintaan pengiriman.',
            ];
        }

        $ids = $body['id'] ?? [];

        if (!is_array($ids)) {
            $ids = [$ids];
        }

        $fonnteId = $ids[0] ?? null;

        if (!$fonnteId) {
            return [
                'success' => false,
                'response' => $body,
                'message' => 'Fonnte tidak mengembalikan ID pesan.',
            ];
        }

        return [
            'success' => true,
            'fonnte_id' => (string) $fonnteId,
            'process' => $body['process'] ?? 'pending',
            'response' => $body,
        ];
    }
}