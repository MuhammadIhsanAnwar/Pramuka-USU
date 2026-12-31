<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackWebsiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $contentType = strtolower((string) $response->headers->get('Content-Type'));

        if (! $request->isMethod('GET') || ! $response->isSuccessful() || ! str_starts_with($contentType, 'text/html')) {
            return $response;
        }

        $today = now()->toDateString();

        if ($request->session()->get('public_website_visit_recorded_at') === $today) {
            return $response;
        }

        DB::table('website_visits')->upsert(
            [[
                'visit_date' => $today,
                'visit_count' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]],
            ['visit_date'],
            ['visit_count' => DB::raw('visit_count + 1'), 'updated_at' => now()],
        );

        $request->session()->put('public_website_visit_recorded_at', $today);

        return $response;
    }
}
