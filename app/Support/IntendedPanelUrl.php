<?php

namespace App\Support;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Http\Request;

final class IntendedPanelUrl
{
    public static function normalize(Request $request, mixed $url): ?string
    {
        if (! \is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));
        $path = $parts['path'] ?? null;

        if (! \is_array($parts)
            || ! \is_string($path)
            || ! str_starts_with($path, '/')
            || str_starts_with($path, '//')
            || str_contains($path, '\\')
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['host']) && strcasecmp($parts['host'], $request->getHost()) !== 0) {
            return null;
        }

        $decodedPath = rawurldecode($path);
        if (str_starts_with($decodedPath, '//')
            || str_contains($decodedPath, '\\')
            || preg_match('#(?:^|/)\.{1,2}(?:/|$)#', $decodedPath)) {
            return null;
        }

        if (\in_array(rtrim($decodedPath, '/'), [
            '/login',
            '/login/with-intended',
            '/logout',
            '/admin/login',
            '/user/login',
        ], true)) {
            return null;
        }

        return $path.(isset($parts['query']) ? '?'.$parts['query'] : '');
    }

    public static function userCanAccess(User $user, string $url): bool
    {
        if (! $user->is_active) {
            return false;
        }

        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));

        if ($path === '/admin' || str_starts_with($path, '/admin/')) {
            return $user->hasRole(RoleName::Admin->value);
        }

        if ($path === '/user' || str_starts_with($path, '/user/')) {
            return $user->hasRole(RoleName::User->value)
                && ! $user->hasRole(RoleName::Admin->value);
        }

        return true;
    }
}
