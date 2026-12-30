<?php

namespace Tests\Feature;

use App\Models\EventAgenda;
use App\Models\PresensiSession;
use App\Services\AttendanceService;
use App\Services\PresensiService;
use Tests\TestCase;

class AttendanceLocationServiceTest extends TestCase
{
    public function test_attendance_is_not_within_radius_when_the_target_location_is_unconfigured(): void
    {
        $this->assertFalse(
            app(AttendanceService::class)->isWithinRadius(new EventAgenda, 3.5617, 98.6561),
        );
        $this->assertFalse(
            app(PresensiService::class)->isWithinRadius(new PresensiSession, 3.5617, 98.6561),
        );
    }
}
