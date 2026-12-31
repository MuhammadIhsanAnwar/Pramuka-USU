<?php

namespace Tests\Feature;

use App\Filament\Admin\Widgets\WebsiteVisitChartWidget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WebsiteVisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_counts_only_one_successful_public_visit_per_session_per_day(): void
    {
        $this->get('/')
            ->assertOk();

        $this->get('/tentang-kami')
            ->assertOk();

        $this->assertDatabaseHas('website_visits', [
            'visit_date' => today()->toDateString(),
            'visit_count' => 1,
        ]);
    }

    public function test_it_does_not_count_redirects_or_login_pages(): void
    {
        $this->get('/home')
            ->assertRedirect('/');

        $this->get('/login')
            ->assertOk();

        $this->assertDatabaseCount('website_visits', 0);
    }

    public function test_dashboard_chart_contains_daily_visit_counts_for_the_last_thirty_days(): void
    {
        $today = today();
        $yesterday = $today->copy()->subDay();

        DB::table('website_visits')->insert([
            [
                'visit_date' => $today->toDateString(),
                'visit_count' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'visit_date' => $yesterday->toDateString(),
                'visit_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $widget = new WebsiteVisitChartWidget();
        $getData = new \ReflectionMethod($widget, 'getData');
        $chartData = $getData->invoke($widget);

        $this->assertCount(30, $chartData['labels']);
        $this->assertSame(3, $chartData['datasets'][0]['data'][28]);
        $this->assertSame(5, $chartData['datasets'][0]['data'][29]);
    }
}
