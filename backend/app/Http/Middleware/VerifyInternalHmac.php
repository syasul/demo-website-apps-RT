<?php

namespace App\Http\Middleware;

use App\Support\RtEngineClient;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class VerifyInternalHmac
{
    private const MAX_CLOCK_SKEW_SECS = 300;

    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('services.rt_engine.hmac_secret', '');
        $timestamp = $request->header('X-Timestamp');
        $nonce = $request->header('X-Nonce');
        $signature = $request->header('X-Signature');

        if ($secret === '' || ! is_numeric($timestamp) || empty($nonce) || empty($signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Missing internal HMAC headers.',
                'data' => null,
                'meta' => null,
                'errors' => null,
            ], 401);
        }

        $ts = (int) $timestamp;
        if (abs(now()->timestamp - $ts) > self::MAX_CLOCK_SKEW_SECS) {
            return response()->json([
                'success' => false,
                'message' => 'Internal HMAC timestamp expired.',
                'data' => null,
                'meta' => null,
                'errors' => null,
            ], 401);
        }

        $expected = RtEngineClient::sign($secret, $ts, (string) $nonce, $request->getContent());
        if (! hash_equals($expected, (string) $signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid internal HMAC signature.',
                'data' => null,
                'meta' => null,
                'errors' => null,
            ], 401);
        }

        if (! Cache::add("hmac_nonce:{$nonce}", true, self::MAX_CLOCK_SKEW_SECS)) {
            return response()->json([
                'success' => false,
                'message' => 'Replay attack detected: nonce already used.',
                'data' => null,
                'meta' => null,
                'errors' => null,
            ], 401);
        }

        return $next($request);
    }
}
