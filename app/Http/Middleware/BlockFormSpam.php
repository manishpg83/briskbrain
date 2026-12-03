<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Silently drops bot submissions on public forms.
 *
 * Forms include @include('partials.spam-guard'), which adds:
 *  - "website": a hidden honeypot field that people never fill in
 *  - "form_token": the encrypted time the form was rendered
 *
 * A submission is treated as spam when the honeypot has a value, the token is
 * missing or tampered with, or the form was sent faster than a person could
 * fill it in. Bots get a normal-looking response so they don't adapt.
 */
class BlockFormSpam
{
    private const MIN_SECONDS = 3;

    public function handle(Request $request, Closure $next, string $redirect = 'back'): Response
    {
        if ($this->isSpam($request)) {
            Log::info('Blocked form spam', ['path' => $request->path(), 'ip' => $request->ip()]);

            return $redirect === 'back'
                ? back()->with('message', 'Thank you! Your submission has been received.')
                : redirect($redirect);
        }

        return $next($request);
    }

    private function isSpam(Request $request): bool
    {
        if (filled($request->input('website'))) {
            return true;
        }

        try {
            $renderedAt = (int) decrypt((string) $request->input('form_token'));
        } catch (DecryptException) {
            return true;
        }

        return (time() - $renderedAt) < self::MIN_SECONDS;
    }
}
