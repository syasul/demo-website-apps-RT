<?php

namespace App\Support;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RtEngineClient
{
    public function __construct(
        private readonly string $baseUrl = '',
        private readonly string $hmacSecret = '',
    ) {}

    public static function make(): self
    {
        return new self(
            baseUrl: rtrim((string) config('services.rt_engine.url', 'http://engine:8081'), '/'),
            hmacSecret: (string) config('services.rt_engine.hmac_secret', ''),
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function renderLetter(array $payload): Response
    {
        $json = (string) json_encode($payload, JSON_THROW_ON_ERROR);
        $timestamp = now()->timestamp;
        $nonce = (string) Str::uuid7();
        $signature = self::sign($this->hmacSecret, $timestamp, $nonce, $json);

        return Http::timeout(15)
            ->withHeaders([
                'X-Timestamp' => (string) $timestamp,
                'X-Nonce' => $nonce,
                'X-Signature' => $signature,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->withBody($json, 'application/json')
            ->post("{$this->baseUrl}/v1/letters/render");
    }

    public static function sign(string $secret, int $timestamp, string $nonce, string $body): string
    {
        return hash_hmac('sha256', "{$timestamp}.{$nonce}.{$body}", $secret);
    }
}
