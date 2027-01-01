<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Pages\EditProfile;
use App\Http\Middleware\RedirectFilamentToLogin;
use Filament\Actions\Action;
use Filament\Enums\UserMenuPosition;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->default()
            ->profile(EditProfile::class, false)
            ->userMenu(true, UserMenuPosition::Topbar)
            ->userMenuItems([
                Action::make('dashboard')
                    ->label('Dashboard')
                    ->url('/admin')
                    ->sort(-2),
            ])
            ->topbar(true)
            ->globalSearch(false)
            ->darkMode(false)
            ->navigationGroups([
                'Manajemen Anggota',
                'Manajemen Kegiatan',
                'Manajemen Konten',
                'Surat',
                'Pengaturan',
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->renderHook('panels::topbar.start', fn () => view('filament.admin.topbar-brand'))
            ->renderHook('panels::global-search.after', fn () => view('filament.shared.topbar-actions', [
                'scope' => 'admin',
            ]))
            ->renderHook('panels::styles.after', fn () => view('filament.overrides'))
            ->renderHook('panels::scripts.after', fn () => view('filament.overrides-js'))
            ->colors([
                'primary' => Color::hex('#3E271A'),
                'warning' => Color::hex('#C9A227'),
                'gray' => Color::Neutral,
            ])
            ->font('Inter')
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->authMiddleware([RedirectFilamentToLogin::class], isPersistent: true);
    }
}
