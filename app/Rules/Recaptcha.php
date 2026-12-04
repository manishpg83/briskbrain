<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Verifies a Google reCAPTCHA v2 ("I'm not a robot") token with Google's siteverify API.
 */
class Recaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            $fail('Please confirm that you are not a robot.');
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (Throwable $e) {
            report($e);
            $fail('We could not verify the captcha. Please try again.');
            return;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            $fail('Captcha verification failed. Please try again.');
        }
    }
}
