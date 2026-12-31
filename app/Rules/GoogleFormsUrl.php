<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GoogleFormsUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false) {
            $fail('Masukkan URL Google Forms yang valid.');

            return;
        }

        $parts = parse_url($value);

        if (! is_array($parts)
            || strtolower($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['fragment'])
            || (isset($parts['port']) && $parts['port'] !== 443)
        ) {
            $fail('URL harus menggunakan tautan Google Forms resmi melalui HTTPS.');

            return;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        $isGoogleFormsViewUrl = $host === 'docs.google.com'
            && preg_match('#^/forms/(?:u/\d+/)?d/(?:e/)?[A-Za-z0-9_-]+/viewform/?$#D', $path) === 1;
        $isGoogleFormsShortUrl = $host === 'forms.gle'
            && preg_match('#^/[A-Za-z0-9_-]+/?$#D', $path) === 1;

        if (! $isGoogleFormsViewUrl && ! $isGoogleFormsShortUrl) {
            $fail('Gunakan tautan formulir dari docs.google.com/forms atau forms.gle.');
        }
    }
}
