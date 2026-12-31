<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectFilamentToLogin;
use Filament\Facades\Filament;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;
use Livewire\Mechanisms\PersistentMiddleware\PersistentMiddleware;
use Tests\TestCase;

class FilamentPanelMiddlewareTest extends TestCase
{
    public function test_panel_session_middleware_is_not_reapplied_to_livewire_requests(): void
    {
        $persistentMiddleware = app(PersistentMiddleware::class)->getPersistentMiddleware();

        foreach (['admin', 'user'] as $panelId) {
            $panel = Filament::getPanel($panelId);

            $this->assertContains(EncryptCookies::class, $panel->getMiddleware());
            $this->assertContains(StartSession::class, $panel->getMiddleware());
            $this->assertSame([RedirectFilamentToLogin::class], $panel->getAuthMiddleware());
        }

        $this->assertNotContains(EncryptCookies::class, $persistentMiddleware);
        $this->assertNotContains(StartSession::class, $persistentMiddleware);
        $this->assertContains(RedirectFilamentToLogin::class, $persistentMiddleware);
    }
}
