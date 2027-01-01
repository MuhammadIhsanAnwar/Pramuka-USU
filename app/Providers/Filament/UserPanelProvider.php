<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Widgets\AttendanceChartWidget;
use App\Filament\Admin\Widgets\NewsMonthlyChartWidget;
use App\Filament\Admin\Widgets\WebsiteVisitChartWidget;
use App\Filament\User\Pages\EditProfile;
use App\Filament\User\Pages\HeregistrationPage;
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

class UserPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('user')
            ->path('user')

            ->profile(EditProfile::class, false)
            ->userMenu(true, UserMenuPosition::Topbar)
            ->userMenuItems([
                Action::make('dashboard')
                    ->label('Dashboard')
                    ->url('/user')
                    ->sort(-2),
            ])
            ->topbar(true)
            ->globalSearch(false)
            ->darkMode(false)
            ->middleware(['maintenance'])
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
            ->renderHook('panels::topbar.start', fn () => view('filament.user.topbar-brand'))
            ->renderHook('panels::global-search.after', fn () => view('filament.shared.topbar-actions', [
                'scope' => 'user',
                'showNotifications' => true,
            ]))
            ->renderHook('panels::styles.after', fn () => view('filament.overrides'))
            ->renderHook('panels::scripts.after', fn () => view('filament.overrides-js'))
            ->colors([
                'primary' => Color::hex('#3E271A'),
                'warning' => Color::hex('#C9A227'),
                'gray' => Color::Neutral,
            ])
            ->font('Inter')
            ->discoverPages(in: app_path('Filament/User/Pages'), for: 'App\\Filament\\User\\Pages')
            ->pages([
                HeregistrationPage::class,
            ])
            ->discoverWidgets(in: app_path('Filament/User/Widgets'), for: 'App\\Filament\\User\\Widgets')
            ->widgets([
                WebsiteVisitChartWidget::class,
                AttendanceChartWidget::class,
                NewsMonthlyChartWidget::class,
            ])
            ->authMiddleware([RedirectFilamentToLogin::class], isPersistent: true);
    }
}
