<?php

namespace App\Http\Responses;

use App\Enums\RoleName;
use App\Models\User;
use App\Services\HeregistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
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

        if ($user instanceof User && $user->hasRole(RoleName::Admin->value)) {
            return redirect()->intended(url('/admin'));
        }

        if ($user instanceof User && app(HeregistrationService::class)->pendingCampaignFor($user) !== null) {
            return redirect()->to(url('/user/heregistrasi'));
        }

        if ($user instanceof User && $user->needsProfileCompletion()) {
            return redirect()->intended(url('/user'));
        }

        return redirect()->intended(url('/user'));
    }
}
