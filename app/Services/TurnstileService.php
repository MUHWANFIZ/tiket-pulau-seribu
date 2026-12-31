<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TurnstileService
{
    public function isEnabled(): bool
    {
        return filled(config('services.turnstile.sitekey'))
            && filled(config('services.turnstile.secret'));
    }

    /**
     * Verify a Cloudflare Turnstile response token against the Siteverify API.
     */
    public function verify(Request $request, string $expectedAction): bool
    {
        if (! $this->isEnabled()) {
            return ! app()->environment('production');
        }

        $token = $request->input('cf-turnstile-response');
        $allowedHostnames = config('services.turnstile.hostnames', []);

        if (! is_string($token) || $token === '' || strlen($token) > 2048) {
            return false;
        }

        if (empty($allowedHostnames)) {
            Log::warning('Turnstile verification failed closed: TURNSTILE_HOSTNAMES is empty.');

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => (string) config('services.turnstile.secret'),
                    'response' => $token,
                    'remoteip' => (string) $request->ip(),
                ]);

            if (! $response->ok()) {
                Log::warning('Turnstile siteverify returned non-2xx status.', [
                    'status' => $response->status(),
                    'action' => $expectedAction,
                ]);

                return false;
            }

            $result = $response->json();
        } catch (Throwable $e) {
            Log::warning('Turnstile siteverify request failed.', [
                'action' => $expectedAction,
                'error' => $e->getMessage(),
            ]);

            return false;
        }

        if (! is_array($result)) {
            return false;
        }

        $success = ($result['success'] ?? false) === true;
        $action = $result['action'] ?? null;
        $hostname = $result['hostname'] ?? null;

        return $success
            && is_string($action)
            && $action === $expectedAction
            && is_string($hostname)
            && in_array($hostname, $allowedHostnames, true);
    }
}
