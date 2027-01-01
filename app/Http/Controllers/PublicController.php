<?php

namespace App\Http\Controllers;

use App\Enums\UserKind;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\Gallery;
use App\Models\GoogleForm;
use App\Models\HistoryPage;
use App\Models\IncomingLetter;
use App\Models\MabigusMember;
use App\Models\NewsCategory;
use App\Models\NewsPost;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\MemberQrCodeService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home(): View
    {
        SiteSetting::ensureDefaultSettings();

        $homeData = Cache::get('public.home.data');

        if (! is_array($homeData)
            || ! isset($homeData['latestNews'])
            || ! $homeData['latestNews'] instanceof Collection
        ) {
            $homeData = $this->buildHomeData();
            Cache::put('public.home.data', $homeData, now()->addMinutes(5));
        }

        return view('public.home', [
            'siteName' => $this->siteName(),
            'backgroundImage' => $this->resolveHomeAsset('home_background_image', '/storage/beranda/Beranda.png'),
            'videoIntro' => $this->resolveHomeAsset('intro_video', '/storage/beranda/Intro.mp4'),
            'brandLogos' => $this->resolveHomeAssets('home_brand_logos'),
            'quoteText' => $this->settingValue('home_quote_text', 'We never fail when we try to do our duty, we always fail when we neglect to do it.'),
            'quoteAuthor' => $this->settingValue('home_quote_author', 'Lord Baden Powell'),
            ...$homeData,
        ]);
    }

    private function resolveHomeAssets(string $key): array
    {
        $setting = SiteSetting::query()
            ->where('setting_key', $key)
            ->first();

        if ($setting !== null && $setting->is_public === false) {
            return [];
        }

        $value = $setting?->value;

        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        if (is_string($value)) {
            $path = $this->normalizeSettingPath($value);

            return $path ? [$path] : [];
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(function ($item) {
            if (is_string($item)) {
                return $this->normalizeSettingPath($item);
            }

            if (is_array($item) && isset($item['path'])) {
                return $this->normalizeSettingPath($item['path']);
            }

            return null;
        }, $value)));
    }

    private function resolveHomeAsset(string $key, string $default): ?string
    {
        $setting = SiteSetting::query()
            ->where('setting_key', $key)
            ->first();

        if ($setting !== null && $setting->is_public === false) {
            return null;
        }

        $value = $this->settingValue($key, $default, true);

        if ($value === false) {
            return null;
        }

        if ($value === null || $value === '') {
            return $this->normalizeSettingPath($default);
        }

        return $this->normalizeSettingPath($value);
    }

    private function normalizeSettingPath(mixed $path): ?string
    {
        if ($path === false || $path === null || $path === '') {
            return null;
        }

        if (is_string($path) && Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalizedPath = trim((string) $path);

        if ($normalizedPath === '') {
            return null;
        }

        $normalizedPath = str_replace('\\', '/', $normalizedPath);
        $publicRoot = str_replace('\\', '/', public_path());

        if ($publicRoot !== '' && Str::startsWith($normalizedPath, $publicRoot)) {
            $normalizedPath = substr($normalizedPath, strlen($publicRoot));
        }

        $normalizedPath = preg_replace('#^(?:public/)?storage/(?:app/public/)?#', '', $normalizedPath) ?? $normalizedPath;
        $normalizedPath = ltrim($normalizedPath, '/');

        if ($normalizedPath === '') {
            return null;
        }

        if (Str::startsWith($normalizedPath, ['home_brand_logo/', 'home_brand_logos/', 'beranda/', 'intro_video/', 'logo/', 'sdgs/'])) {
            return asset('storage/'.$normalizedPath);
        }

        return asset($normalizedPath);
    }

    private function buildHomeData(): array
    {
        return [
            'latestNews' => NewsPost::query()
                ->published()
                ->with(['category', 'author'])
                ->latest('published_at')
                ->take(3)
                ->get(),
            'upcomingAgendas' => EventAgenda::query()
                ->published()
                ->upcoming()
                ->orderBy('starts_at')
                ->take(3)
                ->get(),
            'galleryItems' => Gallery::query()
                ->with('uploader')
                ->latest()
                ->take(6)
                ->get(),
            'stats' => [
                'users' => User::query()->active()->count(),
                'pembina' => User::query()->active()->pembina()->count(),
                'peserta_didik' => User::query()->active()->pesertaDidik()->count(),
                'news' => NewsPost::query()->published()->count(),
                'agendas' => EventAgenda::query()->published()->count(),
                'attendance' => Attendance::query()->count(),
            ],
        ];
    }

    public function about(MemberQrCodeService $memberQrCodeService): View
    {
        $unitCategories = [
            'Gugus Depan' => 'Gugus Depan',
            'Ambalan' => 'Ambalan',
            'Racana' => 'Racana',
        ];

        $teamMembers = User::query()
            ->active()
            ->where(function (Builder $query): void {
                $query->whereNull('jenis_user')
                    ->orWhere('jenis_user', '!=', UserKind::Tamu->value);
            })
            ->withoutCalonAnggota()
            ->whereNotNull('satuan')
            ->where('satuan', '!=', '')
            ->where(function (Builder $query) use ($unitCategories): void {
                foreach ($unitCategories as $prefix) {
                    $query->orWhere('satuan', 'like', $prefix.'%');
                }
            })
            ->orderBy('satuan')
            ->orderBy('name')
            ->get(['id', 'name', 'satuan', 'nta', 'jabatan', 'avatar_path', 'uuid', 'qr_code_path']);

        $teamMembers->each(
            fn (User $member) => $memberQrCodeService->generateFor($member),
        );

        /** @var \Illuminate\Database\Eloquent\Collection<int, MabigusMember> $mabigusMembers */
        $mabigusMembers = MabigusMember::query()
            ->orderByRaw("CASE
                WHEN LOWER(TRIM(jabatan)) LIKE 'kamabigus%' OR LOWER(TRIM(jabatan)) LIKE 'ketua mabigus%' THEN 0
                WHEN LOWER(TRIM(jabatan)) LIKE 'ketua harian%' THEN 1
                WHEN LOWER(TRIM(jabatan)) LIKE 'wakamabigus%' OR LOWER(TRIM(jabatan)) LIKE 'waka mabigus%' OR LOWER(TRIM(jabatan)) LIKE 'wakil kamabigus%' THEN 2
                WHEN LOWER(TRIM(jabatan)) LIKE 'sekretaris%' THEN 3
                WHEN LOWER(TRIM(jabatan)) LIKE 'bendahara%' THEN 4
                WHEN LOWER(TRIM(jabatan)) LIKE 'bidang%' THEN 5
                WHEN LOWER(TRIM(jabatan)) LIKE 'kepala lpk%' THEN 7
                WHEN LOWER(TRIM(jabatan)) LIKE 'ketua lpk%' THEN 8
                WHEN LOWER(TRIM(jabatan)) LIKE 'anggota lpk%' THEN 9
                WHEN LOWER(TRIM(jabatan)) LIKE 'anggota%' THEN 6
                ELSE 10
            END")
            ->orderBy('name')
            ->get();
        $mabigusMembers->each(
            fn (MabigusMember $member) => $memberQrCodeService->generateFor($member),
        );

        $teamGroups = collect([
            'Majelis Pembimbing Gugus Depan dan LPK' => collect([
                'Anggota Mabigus dan LPK' => $mabigusMembers,
            ]),
        ])->merge(
            collect($unitCategories)->map(
                fn (string $prefix) => $teamMembers
                    ->filter(fn (User $member): bool => Str::startsWith((string) $member->satuan, $prefix))
                    ->groupBy('satuan'),
            ),
        );

        $preferredUnitOrder = [
            'Ambalan' => [
                'Ambalan Soetan Koemala Pontas' => 0,
                'Ambalan Rasuna Said' => 1,
            ],
            'Racana' => [
                'Racana Soetan Koemala Pontas' => 0,
                'Racana Rasuna Said' => 1,
            ],
        ];
        $gugusDepanPositionRank = static function (User $member): int {
            $jabatan = Str::lower(trim((string) $member->jabatan));

            if (Str::startsWith($jabatan, 'ketua')) {
                return 0;
            }

            if (Str::startsWith($jabatan, 'pembina')) {
                return 1;
            }

            return 2;
        };
        $positionOrder = [
            'Ambalan' => [
                'pradana' => 0,
                'pemangku adat' => 1,
                'kerani' => 2,
                'bendahara' => 3,
                'ketua bidang' => 4,
                'anggota' => 5,
            ],
            'Racana' => [
                'ketua bidang' => 4,
                'ketua' => 0,
                'pemangku adat' => 1,
                'sekretaris' => 2,
                'bendahara' => 3,
                'anggota' => 5,
            ],
        ];
        $positionRank = static function (User $member, string $category) use ($positionOrder): int {
            $jabatan = Str::lower(trim((string) $member->jabatan));
            $jabatan = $jabatan === '' ? 'anggota' : $jabatan;

            foreach ($positionOrder[$category] as $position => $rank) {
                if (Str::startsWith($jabatan, $position)) {
                    return $rank;
                }
            }

            return 6;
        };

        $teamGroups->put(
            'Gugus Depan',
            $teamGroups->get('Gugus Depan')
                ->map(fn (Collection $members): Collection => $members
                    ->sort(fn (User $left, User $right): int => [
                        $gugusDepanPositionRank($left),
                        Str::lower($left->name),
                    ] <=> [
                        $gugusDepanPositionRank($right),
                        Str::lower($right->name),
                    ])
                    ->values()),
        );

        foreach ($preferredUnitOrder as $category => $unitOrder) {
            $teamGroups->put(
                $category,
                $teamGroups->get($category)
                    ->sortKeysUsing(fn (string $left, string $right): int => [
                        $unitOrder[$left] ?? count($unitOrder),
                        $left,
                    ] <=> [
                        $unitOrder[$right] ?? count($unitOrder),
                        $right,
                    ])
                    ->map(fn (Collection $members): Collection => $members
                        ->sort(fn (User $left, User $right): int => [
                            $positionRank($left, $category),
                            Str::lower($left->name),
                        ] <=> [
                            $positionRank($right, $category),
                            Str::lower($right->name),
                        ])
                        ->values()),
            );
        }

        $calonAnggotaMembers = User::query()
            ->active()
            ->calonAnggota()
            ->orderBy('satuan')
            ->orderBy('name')
            ->get(['id', 'name', 'satuan', 'jabatan', 'avatar_path', 'uuid', 'qr_code_path']);

        $calonAnggotaMembers->each(
            fn (User $member) => $memberQrCodeService->generateFor($member),
        );

        $teamGroups->put(
            'Calon Anggota',
            $calonAnggotaMembers->groupBy(fn (): string => 'Calon Anggota'),
        );

        $defaultTeamCategory = 'Majelis Pembimbing Gugus Depan dan LPK';
        $selectedTeamCategory = request()->query('kategori');

        if ($selectedTeamCategory === 'Tamu') {
            $selectedTeamCategory = 'Calon Anggota';
        }

        if (! is_string($selectedTeamCategory) || ! $teamGroups->has($selectedTeamCategory)) {
            $selectedTeamCategory = $defaultTeamCategory;
        }

        $memberStats = [
            'mabigus_lpk' => $mabigusMembers->count(),
            'pembina_08_137' => User::query()->where('satuan', 'Gugus Depan Gerakan Pramuka Kota Medan 08-137')->count(),
            'pembina_08_138' => User::query()->where('satuan', 'Gugus Depan Gerakan Pramuka Kota Medan 08-138')->count(),
            'anggota_racana_soetan' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Racana Soetan Koemala Pontas')
                ->count(),
            'anggota_racana_rasuna' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Racana Rasuna Said')
                ->count(),
            'anggota_ambalan_soetan' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Ambalan Soetan Koemala Pontas')
                ->count(),
            'anggota_ambalan_rasuna' => User::query()
                ->withoutCalonAnggota()
                ->whereNotIn('jenis_user', [UserKind::Purna->value, UserKind::Tamu->value])
                ->where('satuan', 'Ambalan Rasuna Said')
                ->count(),
            'calon_anggota' => User::query()->calonAnggota()->count(),
        ];

        return view('public.about', [
            'siteName' => $this->siteName(),
            'teamGroups' => $teamGroups,
            'selectedTeamCategory' => $selectedTeamCategory,
            'memberStats' => $memberStats,
            'aboutVision' => $this->settingValue('about_vision', 'Menjadi wadah Pramuka kampus yang unggul, beretika, dan berpengaruh dalam pembangunan karakter bangsa.'),
            'aboutMission' => $this->settingValue('about_mission', 'Membina kader berjiwa luhur, disiplin, mandiri, dan berbakti kepada masyarakat.'),
        ]);
    }

    public function history(): View
    {
        $historyPage = HistoryPage::query()
            ->active()
            ->orderBy('updated_at', 'desc')
            ->first();

        if ($historyPage === null) {
            return view('public.history', [
                'siteName' => $this->siteName(),
                'title' => 'Sejarah',
                'lead' => 'Gerakan Pramuka di USU tumbuh sebagai bagian dari penguatan karakter mahasiswa dan kader kepemimpinan.',
                'content' => '<p>Unit ini berperan aktif dalam kegiatan kampus, pembinaan internal, dan jejaring antar gugus depan.</p><p>Perjalanan organisasi dibangun di atas semangat Dasa Dharma dan Tri Satya.</p>',
                'photo_paths' => [],
            ]);
        }

        return view('public.history', [
            'siteName' => $this->siteName(),
            'title' => $historyPage->title,
            'lead' => $historyPage->lead,
            'content' => $historyPage->content,
            'photo_paths' => $historyPage->photo_paths ?? [],
        ]);
    }

    public function visionMission(): View
    {
        return $this->pageView('Visi Misi', 'Visi dan misi organisasi menjadi arah pembinaan, pelayanan, dan pengabdian anggota.', [
            'Visi: menjadi organisasi Pramuka universitas yang unggul, inklusif, dan berdampak.',
            'Misi: membina kader yang berkarakter, menguatkan kegiatan kepemimpinan, dan memperluas kontribusi sosial.',
        ]);
    }

    public function structure(): View
    {
        return $this->pageView('Struktur Organisasi', 'Struktur organisasi memastikan koordinasi yang jelas antara pembina, pengurus, dan anggota.', [
            'Pembina bertugas mengarahkan pembinaan dan menjaga arah organisasi.',
            'Pengurus menjalankan program kerja, administrasi, dan koordinasi kegiatan.',
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $selectedCategory = $request->string('kategori')->toString();

        $newsQuery = NewsPost::query()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at');

        if ($selectedCategory !== '') {
            $newsQuery->whereHas('category', function ($query) use ($selectedCategory): void {
                $query->active()->where('slug', $selectedCategory);
            });
        }

        $newsPosts = $newsQuery->paginate(9)->withQueryString();

        return view('public.news.index', [
            'siteName' => $this->siteName(),
            'newsPosts' => $newsPosts,
            'categories' => NewsCategory::query()
                ->active()
                ->orderBy('name')
                ->get(),
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function formsIndex(): View
    {
        return view('public.forms.index', [
            'siteName' => $this->siteName(),
            'googleForms' => GoogleForm::query()
                ->available()
                ->orderBy('starts_at')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function formsShow(string $googleForm): View
    {
        $googleForm = GoogleForm::query()
            ->available()
            ->findOrFail($googleForm);

        return view('public.forms.show', [
            'siteName' => $this->siteName(),
            'googleForm' => $googleForm,
            'embeddedUrl' => $googleForm->embeddedUrl(),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $newsPost = NewsPost::query()
            ->published()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $newsPost->increment('viewer_count');

        $relatedNews = NewsPost::query()
            ->published()
            ->where('id', '!=', $newsPost->id)
            ->where('news_category_id', $newsPost->news_category_id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', [
            'siteName' => $this->siteName(),
            'newsPost' => $newsPost,
            'relatedNews' => $relatedNews,
        ]);
    }

    public function agendaIndex(Request $request): View
    {
        $selectedYear = $request->query('tahun');
        $selectedType = $request->query('jenis');

        $yearQuery = EventAgenda::query()
            ->published()
            ->selectRaw('YEAR(starts_at) as year')
            ->distinct()
            ->orderByRaw('year asc')
            ->pluck('year')
            ->filter()
            ->map(fn ($year) => (int) $year)
            ->values()
            ->all();

        $currentYear = (int) now()->format('Y');
        $availableYears = array_unique(array_merge([2026], $yearQuery, [$currentYear]));
        sort($availableYears);

        // available types from DB (normalize to lowercase, prefer Indonesian label 'eksternal')
        $typeQuery = EventAgenda::query()
            ->published()
            ->select('type')
            ->distinct()
            ->pluck('type')
            ->filter()
            ->map(fn ($t) => strtolower(trim((string) $t)))
            ->map(fn ($t) => $t === 'external' ? 'eksternal' : $t)
            ->unique()
            ->values()
            ->all();

        $availableTypes = array_values(array_filter($typeQuery));
        if (empty($availableTypes)) {
            $availableTypes = ['internal', 'eksternal'];
        }

        $agendas = EventAgenda::query()
            ->published()
            ->when(filled($selectedYear), function ($query) use ($selectedYear) {
                if (is_numeric($selectedYear)) {
                    $query->whereYear('starts_at', (int) $selectedYear);
                }
            })
            ->when(filled($selectedType), function ($query) use ($selectedType) {
                $sel = strtolower((string) $selectedType);
                $sel = $sel === 'external' ? 'eksternal' : $sel;
                $query->whereRaw('LOWER(type) = ?', [$sel]);
            })
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.agenda.index', [
            'siteName' => $this->siteName(),
            'agendas' => $agendas,
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'availableTypes' => $availableTypes,
            'selectedType' => $selectedType,
        ]);
    }

    public function agendaShow(EventAgenda $eventAgenda): View
    {
        $eventAgenda->loadMissing(['creator', 'presensiSessions' => fn ($query) => $query->where('status', 'published')->orderBy('starts_at')]);

        return view('public.agenda.show', [
            'siteName' => $this->siteName(),
            'agenda' => $eventAgenda,
        ]);
    }

    public function galleryIndex(): View
    {
        $galleries = Gallery::query()
            ->with(['uploader', 'folder'])
            ->latest()
            ->paginate(12);

        return view('public.gallery.index', [
            'siteName' => $this->siteName(),
            'galleries' => $galleries,
        ]);
    }

    public function galleryShow(Gallery $gallery): View
    {
        $gallery->loadMissing(['uploader', 'folder']);

        return view('public.gallery.show', [
            'siteName' => $this->siteName(),
            'gallery' => $gallery,
        ]);
    }

    public function contact(): View
    {
        return view('public.contact', [
            'siteName' => $this->siteName(),
            'contactEmail' => $this->settingValue('contact_email', 'pramuka@usu.ac.id'),
            'footerSocialLinks' => $this->settingArray('footer_social_links', [
                ['label' => 'Linktree', 'url' => 'https://linktr.ee/PramukaUSU'],
                ['label' => 'Instagram', 'url' => 'https://instagram.com/pramuka_usu'],
                ['label' => 'Facebook', 'url' => 'https://facebook.com/pramukausu1974'],
                ['label' => 'Threads', 'url' => 'https://threads.com/@pramuka_usu'],
                ['label' => 'TikTok', 'url' => 'https://tiktok.com/@pramuka_usu'],
                ['label' => 'YouTube', 'url' => 'https://youtube.com/@pramuka_usu'],
            ]),
        ]);
    }

    public function suratMasuk(): View
    {
        return view('public.surat-masuk', [
            'letters' => IncomingLetter::query()
                ->orderBy('letter_date')
                ->orderBy('id')
                ->paginate(20),
        ]);
    }

    private function pageView(string $title, string $lead, array $points): View
    {
        return view('public.page', [
            'siteName' => $this->siteName(),
            'title' => $title,
            'lead' => $lead,
            'points' => $points,
        ]);
    }

    private function siteName(): string
    {
        return (string) $this->settingValue('site_name', 'Pramuka USU');
    }

    private function settingValue(string $key, mixed $default = null, bool $allowFalsy = false): mixed
    {
        $setting = SiteSetting::query()
            ->where('setting_key', $key)
            ->first();

        if ($setting === null) {
            return $default;
        }

        $value = $setting->value;

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        if (is_array($value)) {
            if (array_key_exists(0, $value) && ! array_key_exists('label', $value) && ! array_key_exists('url', $value)) {
                return $value[0];
            }

            return $allowFalsy ? $value : $default;
        }

        if ($value === null || $value === '') {
            return $allowFalsy ? $value : $default;
        }

        return $value;
    }

    private function settingArray(string $key, mixed $default = []): array
    {
        $setting = SiteSetting::query()
            ->where('setting_key', $key)
            ->first();

        if ($setting === null) {
            return $default;
        }

        $value = $setting->value;

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        if (! is_array($value)) {
            return $default;
        }

        return $value;
    }
}
