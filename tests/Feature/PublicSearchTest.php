<?php

namespace Tests\Feature;

use App\Models\EventAgenda;
use App\Models\Gallery;
use App\Models\HistoryPage;
use App\Models\MabigusMember;
use App\Models\NewsCategory;
use App\Models\NewsPost;
use App\Models\SiteSetting;
use App\Services\SemanticSearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_navbar_opens_search_dialog_on_public_pages(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('site-search-dialog')
            ->assertSee('data-search-open')
            ->assertSee(route('search'), false);
    }

    public function test_semantic_search_finds_published_news_and_agenda_but_not_drafts(): void
    {
        $category = NewsCategory::query()->create([
            'name' => 'Kegiatan',
            'slug' => 'kegiatan',
            'description' => 'Kegiatan Pramuka',
            'is_active' => true,
        ]);

        NewsPost::query()->create([
            'news_category_id' => $category->id,
            'title' => 'Malam Keakraban',
            'slug' => 'malam-keakraban',
            'excerpt' => 'Agenda kegiatan anggota Pramuka.',
            'content' => '<p>Jadwal acara pembinaan dan latihan bersama.</p>',
            'status' => 'publish',
            'published_at' => now(),
        ]);

        NewsPost::query()->create([
            'news_category_id' => $category->id,
            'title' => 'Draf Internal',
            'slug' => 'draf-internal',
            'excerpt' => 'Jadwal internal yang belum diterbitkan.',
            'content' => '<p>Konten ini tidak boleh ditampilkan di pencarian publik.</p>',
            'status' => 'draft',
        ]);

        EventAgenda::query()->create([
            'name' => 'Kemah Bakti',
            'slug' => 'kemah-bakti',
            'location' => 'Lapangan USU',
            'description' => 'Kegiatan luar ruang untuk anggota.',
            'starts_at' => now()->addDays(5),
            'status' => 'published',
        ]);

        $response = $this->getJson(route('search', ['q' => 'jadwal']));
        $titles = collect($response->assertOk()->json('results'))->pluck('title');

        $this->assertTrue($titles->contains('Malam Keakraban'));
        $this->assertTrue($titles->contains('Kemah Bakti'));
        $this->assertFalse($titles->contains('Draf Internal'));
    }

    public function test_search_indexes_history_gallery_about_members_and_contact(): void
    {
        HistoryPage::query()->create([
            'title' => 'Perjalanan Organisasi',
            'slug' => 'perjalanan-organisasi',
            'lead' => 'Riwayat Pramuka di kampus.',
            'content' => '<p>Perjalanan pembinaan berlangsung sejak lama.</p>',
            'is_active' => true,
        ]);

        Gallery::query()->create([
            'title' => 'Dokumentasi Perkemahan',
            'album' => 'Kegiatan',
            'image_path' => 'photos/perkemahan.jpg',
            'description' => 'Foto kegiatan anggota.',
        ]);

        MabigusMember::query()->create([
            'name' => 'Pembina Teladan',
            'jabatan' => 'Ketua Mabigus',
            'nta' => 'NTA-7788',
            'photo_path' => 'mabigus/pembina.jpg',
        ]);

        SiteSetting::query()->create([
            'setting_key' => 'contact_email',
            'setting_group' => 'contact',
            'label' => 'Email Kontak',
            'setting_type' => 'text',
            'setting_value' => ['pramuka@example.test'],
            'is_public' => true,
        ]);

        SiteSetting::query()->create([
            'setting_key' => 'about_vision',
            'setting_group' => 'about',
            'label' => 'Visi internal',
            'setting_type' => 'text',
            'setting_value' => ['rahasia-internal'],
            'is_public' => false,
        ]);

        $this->assertSearchContains('riwayat', 'Perjalanan Organisasi');
        $this->assertSearchContains('foto', 'Dokumentasi Perkemahan');
        $this->assertSearchContains('NTA-7788', 'Pembina Teladan');
        $this->assertSearchContains('hubungi', 'Kontak Pramuka USU');
        $this->assertSearchContains('visi', 'Tentang Pramuka USU');
        $this->assertSame(
            [],
            $this->getJson(route('search', ['q' => 'rahasia-internal']))->assertOk()->json('results'),
        );
    }

    public function test_search_rejects_queries_that_are_too_short(): void
    {
        $this->getJson(route('search', ['q' => 'a']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('q');
    }

    public function test_long_search_text_chunking_finishes_with_a_bounded_final_chunk(): void
    {
        $service = new SemanticSearchService;
        $splitSearchText = new \ReflectionMethod($service, 'splitSearchText');
        $splitSearchText->setAccessible(true);

        $chunks = $splitSearchText->invoke($service, str_repeat('Pramuka konten ', 8000).'TAILMARKER');

        $this->assertGreaterThan(1, count($chunks));
        $this->assertLessThanOrEqual(12000, max(array_map('strlen', $chunks)));
        $this->assertStringEndsWith('TAILMARKER', end($chunks));
    }

    private function assertSearchContains(string $query, string $title): void
    {
        $response = $this->getJson(route('search', ['q' => $query]));

        $response->assertOk();
        $this->assertTrue(
            collect($response->json('results'))->contains('title', $title),
            sprintf('Expected search for "%s" to include "%s".', $query, $title),
        );
    }
}
