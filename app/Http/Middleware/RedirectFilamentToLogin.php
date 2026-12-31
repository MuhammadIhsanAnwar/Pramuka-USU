<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\HeregistrationService;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate as FilamentAuthenticate;
use Illuminate\Support\Facades\Auth;

class RedirectFilamentToLogin extends FilamentAuthenticate
{
    public function handle($request, \Closure $next, ...$guards)
    {
        $panel = Filament::getCurrentPanel();
        $user = auth()->user();

        if ($panel?->getId() === 'user' && $user instanceof User) {
            $service = app(HeregistrationService::class);
            $service->deactivateOverdueUsers();
            $user->refresh();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Anda dinonaktifkan karena tidak menyelesaikan heregistrasi sebelum batas akhir.']);
            }

            $refererPath = parse_url($request->headers->get('referer', ''), PHP_URL_PATH);
            $isHeregistrationRequest = $request->routeIs('filament.user.pages.heregistrasi')
                || ($request->routeIs('livewire.update') && $refererPath === '/user/heregistrasi');
            $isLogoutRequest = $request->routeIs('filament.user.auth.logout')
                || $request->is('user/logout');

            if (! $isHeregistrationRequest && ! $isLogoutRequest && $service->pendingCampaignFor($user) !== null) {
                return redirect()->to(url('/user/heregistrasi'));
            }
        }

        return parent::handle($request, $next, ...$guards);
    }

    protected function redirectTo($request): ?string
    {
        return url('/login');
    }
}
