<?php

namespace App\Http\Responses;

use App\Enums\RoleName;
use App\Models\User;
use App\Services\HeregistrationService;
use App\Support\IntendedPanelUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  Request  $request
     * @return Response
     */
    public function toResponse($request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user instanceof User && ! $user->is_active) {
            Auth::logout();

            if ($request->wantsJson()) {
                return new JsonResponse(['message' => 'Akun Anda dinonaktifkan oleh admin. Silakan hubungi pihak yang berwenang.'], 403);
            }

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda dinonaktifkan oleh admin. Silakan hubungi pihak yang berwenang.']);
        }

        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        $intendedUrl = $this->intendedUrl($request, $user);

        if ($user instanceof User && $user->hasRole(RoleName::Admin->value)) {
            return redirect()->to($intendedUrl ?? url('/admin'));
        }

        if ($intendedUrl !== null && $this->isPresensiScanUrl($intendedUrl)) {
            return redirect()->to($intendedUrl);
        }

        if ($user instanceof User && app(HeregistrationService::class)->pendingCampaignFor($user) !== null) {
            return redirect()->to(url('/user/heregistrasi'));
        }

        if ($user instanceof User && $user->needsProfileCompletion()) {
            return redirect()->to(url('/user'));
        }

        return redirect()->to($intendedUrl ?? url('/user'));
    }

    private function intendedUrl(Request $request, ?User $user): ?string
    {
        if (! $user instanceof User) {
            return null;
        }

        $intendedUrl = IntendedPanelUrl::normalize(
            $request,
            $request->session()->pull('url.intended'),
        );

        return $intendedUrl !== null && IntendedPanelUrl::userCanAccess($user, $intendedUrl)
            ? $intendedUrl
            : null;
    }

    private function isPresensiScanUrl(string $url): bool
    {
        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));

        return preg_match('#^/presensi/(?:session/[^/]+/[^/]+|[^/]+/[^/]+)$#D', $path) === 1;
    }
}
