<?php

namespace App\Services;

use App\Enums\UserKind;
use App\Models\ArchiveFolder;
use App\Models\ArchiveLink;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\Gallery;
use App\Models\GalleryFolder;
use App\Models\GoogleForm;
use App\Models\HeregistrationCampaign;
use App\Models\HeregistrationSubmission;
use App\Models\HistoryPage;
use App\Models\IncomingLetter;
use App\Models\MabigusMember;
use App\Models\MembershipApplication;
use App\Models\NewsCategory;
use App\Models\NewsPost;
use App\Models\OutgoingLetter;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class SemanticSearchService
{
    private const PUBLIC_CONTENT_GRAPH = 'urn:pramuka:public-content';

    private const AUTHENTICATED_CONTENT_GRAPH = 'urn:pramuka:authenticated-content';

    private const ADMIN_CONTENT_GRAPH = 'urn:pramuka:admin-content';

    private const USER_CONTENT_GRAPH_PREFIX = 'urn:pramuka:user-content:';

    private const DOCUMENT_CACHE_KEY = 'semantic-search.documents.v4';

    private const GRAPH_HASH_CACHE_KEY = 'semantic-search.graph-hash.v4';

    private const CACHE_VERSION_KEY = 'semantic-search.cache-version.v4';

    private const SEARCH_LIMIT = 50;

    private const SPARQL_RESULT_LIMIT = 2000;

    private const SEARCH_TEXT_CHUNK_BYTES = 12000;

    private const SEARCH_TEXT_OVERLAP_BYTES = 1024;

    /**
     * @var array<int, array<int, string>>
     */
    private const SEMANTIC_GROUPS = [
        ['berita', 'kabar', 'artikel', 'informasi'],
        ['agenda', 'jadwal', 'kegiatan', 'acara', 'aktivitas'],
        ['forms', 'form', 'formulir', 'pendaftaran', 'registrasi', 'google forms'],
        ['galeri', 'foto', 'dokumentasi', 'album'],
        ['arsip', 'dokumen', 'berkas', 'file', 'unduhan'],
        ['sejarah', 'riwayat', 'perjalanan'],
        ['kontak', 'hubungi', 'email', 'alamat', 'media sosial'],
        ['anggota', 'pembina', 'peserta didik', 'mabigus', 'lpk'],
        ['visi', 'tujuan', 'arah'],
        ['misi', 'program', 'sasaran'],
        ['tentang', 'profil', 'organisasi'],
    ];

    /**
     * @return array<int, array{title: string, section: string, excerpt: string, url: string}>
     */
    public function search(string $query, string $scope = 'public', ?User $user = null): array
    {
        $query = trim($query);
        $queryTerms = $this->queryTerms($query);

        if ($queryTerms === []) {
            return [];
        }

        if (! in_array($scope, ['public', 'user', 'admin'], true)) {
            throw new RuntimeException('The semantic search scope is invalid.');
        }

        if ($scope === 'user' && $user === null) {
            return [];
        }

        $normalizedQuery = Str::lower(preg_replace('/\s+/u', ' ', $query) ?? $query);
        $version = (int) Cache::get(self::CACHE_VERSION_KEY, 1);
        $userKey = $scope === 'user' ? (string) $user?->getKey() : '';
        $resultCacheKey = 'semantic-search.results.v4.'.hash('sha256', $version.'|'.$scope.'|'.$userKey.'|'.$normalizedQuery);

        return Cache::remember($resultCacheKey, now()->addMinute(), function () use ($query, $queryTerms, $scope, $user): array {
            $documents = $this->documentsForScope($scope, $user);
            $graph = match ($scope) {
                'admin' => self::ADMIN_CONTENT_GRAPH,
                'user' => self::USER_CONTENT_GRAPH_PREFIX.hash('sha256', (string) $user?->getKey()),
                default => self::PUBLIC_CONTENT_GRAPH,
            };

            try {
                $driver = DB::connection()->getDriverName();
                $matches = in_array($driver, ['mysql', 'mariadb'], true)
                    ? $this->querySparqlStore($documents, $queryTerms, $graph)
                    : $this->queryLocalGraph($documents, $queryTerms);
            } catch (\Throwable $exception) {
                logger()->warning('Semantic SPARQL search fell back to the local index.', [
                    'scope' => $scope,
                    'exception' => $exception::class,
                ]);
                $matches = $this->queryLocalGraph($documents, $queryTerms);
            }

            $queryWords = $this->queryWords($query);
            $scored = [];

            foreach ($matches as $document) {
                $scored[] = [
                    'score' => $this->scoreDocument($document, $query, $queryWords, $queryTerms),
                    'result' => [
                        'title' => $document['title'],
                        'section' => $document['section'],
                        'excerpt' => $document['snippet'],
                        'url' => $document['url'],
                    ],
                ];
            }

            usort($scored, static fn (array $left, array $right): int => $right['score'] <=> $left['score']);

            return array_slice(array_column($scored, 'result'), 0, self::SEARCH_LIMIT);
        });
    }

    /**
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function documentsForScope(string $scope, ?User $user): array
    {
        $version = (int) Cache::get(self::CACHE_VERSION_KEY, 1);
        $userKey = $scope === 'user' ? (string) $user?->getKey() : '';
        $cacheKey = 'semantic-search.scoped-documents.v4.'.hash('sha256', $version.'|'.$scope.'|'.$userKey);

        return Cache::remember($cacheKey, now()->addMinute(), function () use ($scope, $user): array {
            return match ($scope) {
                'user' => $this->buildUserDocuments($user),
                'admin' => $this->buildAdminDocuments(),
                default => $this->documents(false),
            };
        });
    }

    /**
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function buildUserDocuments(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $documents = [];
        $documents[] = $this->makeDocument(
            'user-page:dashboard:'.$user->getKey(),
            'https://schema.org/WebPage',
            'Dasbor Pengguna',
            'Dasbor Pengguna',
            url('/user'),
            ['ringkasan profil', 'kartu anggota', 'kehadiran pribadi', 'grafik kunjungan website', 'dashboard'],
        );
        $documents[] = $this->makeDocument(
            'user-page:profile:'.$user->getKey(),
            'https://schema.org/Person',
            'Profil Saya',
            $user->name,
            url('/user/profile'),
            [$user->email, $user->jenis_user?->value, $user->nim, $user->kampus, $user->fakultas, $user->program_studi, $user->satuan, $user->jabatan, $user->nta, $user->golongan, $user->tingkatan, $user->tahun_masuk_pramuka_usu],
        );

        foreach ([
            ['rekap-presensi', 'Rekapitulasi Presensi', '/user/attendance-matrix', 'rekap kehadiran, presensi bulanan, persentase keaktifan'],
            ['rekap-kegiatan', 'Rekapitulasi Kegiatan', '/user/attendance-recap', 'ringkasan kegiatan, detail kegiatan, jumlah hadir dan tidak hadir'],
            ['presensi', 'Presensi', '/user/presensi', 'kirim presensi, jadwal presensi, lokasi kegiatan'],
            ['berita', 'Berita', '/user/berita', 'berita, artikel, konten berita'],
            ['kirim-berita', 'Kirim Berita', '/user/kirim-berita', 'berita, kirim berita, artikel'],
            ['berita-terkirim', 'Berita Terkirim', '/user/berita-terkirim', 'berita terkirim, status publikasi, artikel saya'],
            ['pengguna', 'Pengguna', '/user/pengguna', 'daftar anggota, pembina, peserta didik'],
            ['surat-masuk', 'Surat Masuk', '/user/surat-masuk', 'surat masuk, pengirim, nomor surat'],
            ['surat-keluar', 'Surat Keluar', '/user/surat-keluar', 'surat keluar, nomor surat'],
            ['heregistrasi', 'Heregistrasi', '/user/heregistrasi', 'heregistrasi anggota, pembaruan data'],
        ] as [$id, $title, $path, $keywords]) {
            $documents[] = $this->makeDocument(
                'user-page:'.$id.':'.$user->getKey(),
                'https://schema.org/WebPage',
                'Kegiatan',
                $title,
                url($path),
                [$keywords],
            );
        }

        foreach (NewsPost::query()->with('category:id,name')->whereIn('status', ['published', 'publish'])
            ->get(['id', 'news_category_id', 'title', 'excerpt', 'content', 'published_at']) as $post) {
            $documents[] = $this->makeDocument(
                'user-published-news:'.$post->getKey(),
                'https://schema.org/NewsArticle',
                'Berita',
                $post->title,
                url('/user/berita'),
                [$post->category?->name, $post->published_at?->translatedFormat('d F Y'), $post->excerpt, $post->content],
            );
        }

        foreach (User::query()->active()->where('id', '!=', $user->getKey())
            ->get(['id', 'name', 'jenis_user', 'nim', 'kampus', 'fakultas', 'program_studi', 'satuan', 'jabatan', 'nta', 'golongan', 'tingkatan']) as $member) {
            $documents[] = $this->makeDocument(
                'user-member:'.$member->getKey(),
                'https://schema.org/Person',
                'Pengguna',
                $member->name,
                url('/user/pengguna'),
                [$member->jenis_user?->value, $member->nim, $member->kampus, $member->fakultas, $member->program_studi, $member->satuan, $member->jabatan, $member->nta, $member->golongan, $member->tingkatan],
            );
        }

        $newsPosts = NewsPost::query()
            ->where('author_id', $user->getKey())
            ->with('category:id,name')
            ->get(['id', 'news_category_id', 'title', 'excerpt', 'content', 'status', 'published_at']);

        foreach ($newsPosts as $post) {
            $documents[] = $this->makeDocument(
                'user-news:'.$user->getKey().':'.$post->getKey(),
                'https://schema.org/NewsArticle',
                'Berita terkirim',
                $post->title,
                route('filament.user.pages.berita-terkirim'),
                [$post->category?->name, $post->status, $post->published_at?->translatedFormat('d F Y'), $post->excerpt, $post->content],
            );
        }

        $agendas = EventAgenda::query()
            ->published()
            ->orderByDesc('starts_at')
            ->get(['id', 'name', 'location', 'type', 'organizer', 'description', 'starts_at', 'ends_at']);

        foreach ($agendas as $agenda) {
            $content = [$agenda->location, $agenda->type, $agenda->organizer, $agenda->description, $agenda->starts_at?->translatedFormat('d F Y H:i')];
            $documents[] = $this->makeDocument(
                'user-agenda:'.$agenda->getKey(),
                'https://schema.org/Event',
                'Agenda',
                $agenda->name,
                route('filament.user.pages.agenda'),
                $content,
            );
            $documents[] = $this->makeDocument(
                'user-presensi:'.$agenda->getKey(),
                'https://schema.org/Event',
                'Presensi',
                $agenda->name,
                route('filament.user.pages.presensi'),
                $content,
            );
        }

        $targetType = $user->jenis_user?->value;
        if (in_array($targetType, [UserKind::PesertaDidik->value, UserKind::Pembina->value], true)) {
            $campaigns = HeregistrationCampaign::query()
                ->where('opens_at', '<=', now())
                ->where('deadline_at', '>=', now())
                ->where('target_type', $targetType)
                ->whereHas('targetUsers', fn ($query) => $query->whereKey($user->getKey()))
                ->whereDoesntHave('submissions', fn ($query) => $query->where('user_id', $user->getKey()))
                ->get(['id', 'name', 'opens_at', 'deadline_at', 'target_type']);

            foreach ($campaigns as $campaign) {
                $documents[] = $this->makeDocument(
                    'user-heregistration:'.$user->getKey().':'.$campaign->getKey(),
                    'https://schema.org/Event',
                    'Heregistrasi',
                    $campaign->name,
                    route('filament.user.pages.heregistrasi'),
                    [$campaign->opens_at?->translatedFormat('d F Y H:i'), $campaign->deadline_at?->translatedFormat('d F Y H:i'), $campaign->targetTypeLabel()],
                );
            }
        }

        $incomingLetters = IncomingLetter::query()->orderByDesc('letter_date')->get();
        foreach ($incomingLetters as $letter) {
            $documents[] = $this->makeDocument(
                'user-incoming-letter:'.$letter->getKey(),
                'https://schema.org/Message',
                'Surat masuk',
                $letter->subject,
                route('filament.user.pages.surat-masuk'),
                [$letter->sender, $letter->letter_number, $letter->classification, $letter->follow_up, $letter->letter_date?->translatedFormat('d F Y')],
            );
        }

        $outgoingLetters = OutgoingLetter::query()
            ->accessibleBy($user)
            ->orderByDesc('issued_at')
            ->get();
        foreach ($outgoingLetters as $letter) {
            $documents[] = $this->makeDocument(
                'user-outgoing-letter:'.$letter->getKey(),
                'https://schema.org/Message',
                'Surat keluar',
                $letter->letter_type === 'surat_keputusan' ? ($letter->about ?? $letter->number) : ($letter->subject ?? $letter->number),
                route('filament.user.pages.surat-keluar'),
                [$letter->number, $letter->classification, $letter->attachment, $letter->destination, $letter->notes, $letter->issued_at?->translatedFormat('d F Y')],
            );
        }

        $presensiRecords = PresensiRecord::query()
            ->with('session.agenda:id,name')
            ->where('user_id', $user->getKey())
            ->orderByDesc('scanned_at')
            ->get(['id', 'presensi_session_id', 'user_id', 'scanned_at', 'status', 'method']);
        foreach ($presensiRecords as $record) {
            $session = $record->session;
            $documents[] = $this->makeDocument(
                'user-presensi-record:'.$record->getKey(),
                'https://schema.org/EventAttendanceModeEnumeration',
                'Riwayat Presensi',
                $session?->name ?? $session?->agenda?->name ?? 'Presensi kegiatan',
                url('/user/attendance-matrix'),
                [$record->status, $record->method, $record->scanned_at?->translatedFormat('d F Y H:i:s'), $session?->location, $session?->agenda?->name, $session?->targetTypeLabel()],
            );
        }

        foreach (Attendance::query()->with('agenda:id,name,location')->where('user_id', $user->getKey())
            ->orderByDesc('scanned_at')->get(['id', 'event_agenda_id', 'user_id', 'scanned_at', 'status', 'method']) as $record) {
            $documents[] = $this->makeDocument(
                'user-attendance-record:'.$record->getKey(),
                'https://schema.org/EventAttendanceModeEnumeration',
                'Riwayat Presensi',
                $record->agenda?->name ?? 'Presensi kegiatan',
                url('/user/attendance-matrix'),
                [$record->status, $record->method, $record->scanned_at?->translatedFormat('d F Y H:i:s'), $record->agenda?->location],
            );
        }

        foreach (HeregistrationSubmission::query()
            ->with('campaign:id,name,target_type')
            ->where('user_id', $user->getKey())
            ->get(['id', 'campaign_id', 'user_id', 'submitted_at']) as $submission) {
            $documents[] = $this->makeDocument(
                'user-heregistration-submission:'.$submission->getKey(),
                'https://schema.org/Action',
                'Heregistrasi',
                $submission->campaign?->name ?? 'Pengajuan heregistrasi',
                url('/user/heregistrasi'),
                [$submission->campaign?->targetTypeLabel(), $submission->submitted_at?->translatedFormat('d F Y H:i'), 'pengajuan terkirim'],
            );
        }

        return $documents;
    }

    /**
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function buildAdminDocuments(): array
    {
        $documents = collect($this->documents(true))
            ->filter(fn (array $document): bool => in_array($document['section'], ['Berita', 'Agenda', 'Forms', 'Galeri', 'Arsip'], true))
            ->keyBy('id');

        foreach (NewsPost::query()->with('category:id,name')->get(['id', 'news_category_id', 'title', 'excerpt', 'content', 'status', 'published_at']) as $post) {
            $document = $this->makeDocument(
                'admin-news:'.$post->getKey(),
                'https://schema.org/NewsArticle',
                'Berita',
                $post->title,
                route('filament.admin.resources.news-posts.index'),
                [$post->category?->name, $post->status, $post->published_at?->translatedFormat('d F Y'), $post->excerpt, $post->content],
            );
            $documents->put($document['id'], $document);
        }

        foreach (EventAgenda::query()->get(['id', 'name', 'location', 'type', 'organizer', 'description', 'status', 'starts_at', 'ends_at']) as $agenda) {
            $document = $this->makeDocument(
                'admin-agenda:'.$agenda->getKey(),
                'https://schema.org/Event',
                'Agenda',
                $agenda->name,
                route('filament.admin.resources.event-agendas.index'),
                [$agenda->location, $agenda->type, $agenda->organizer, $agenda->status, $agenda->description, $agenda->starts_at?->translatedFormat('d F Y H:i'), $agenda->ends_at?->translatedFormat('d F Y H:i')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (PresensiSession::query()->with('agenda:id,name')->get(['id', 'event_agenda_id', 'name', 'description', 'location', 'status', 'starts_at', 'ends_at']) as $session) {
            $document = $this->makeDocument(
                'admin-presensi:'.$session->getKey(),
                'https://schema.org/Event',
                'Presensi',
                $session->name ?? $session->agenda?->name ?? 'Jadwal presensi',
                route('filament.admin.resources.presensi-sessions.index'),
                [$session->agenda?->name, $session->description, $session->location, $session->status, $session->starts_at?->translatedFormat('d F Y H:i'), $session->ends_at?->translatedFormat('d F Y H:i')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (HeregistrationCampaign::query()->get(['id', 'name', 'opens_at', 'deadline_at', 'target_type']) as $campaign) {
            $document = $this->makeDocument(
                'admin-heregistration:'.$campaign->getKey(),
                'https://schema.org/Event',
                'Heregistrasi',
                $campaign->name,
                route('filament.admin.resources.heregistration-campaigns.index'),
                [$campaign->targetTypeLabel(), $campaign->opens_at?->translatedFormat('d F Y H:i'), $campaign->deadline_at?->translatedFormat('d F Y H:i')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (GoogleForm::query()->get(['id', 'name', 'description', 'starts_at', 'ends_at', 'is_active']) as $form) {
            $document = $this->makeDocument(
                'admin-form:'.$form->getKey(),
                'https://schema.org/Form',
                'Forms',
                $form->name,
                route('filament.admin.resources.google-forms.index'),
                [$form->description, $form->is_active ? 'aktif' : 'nonaktif', $form->starts_at?->translatedFormat('d F Y H:i'), $form->ends_at?->translatedFormat('d F Y H:i')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (GalleryFolder::query()->with('images:id,gallery_folder_id,title,album,description')->get(['id', 'name', 'description']) as $folder) {
            $document = $this->makeDocument(
                'admin-gallery-folder:'.$folder->getKey(),
                'https://schema.org/ImageGallery',
                'Galeri',
                $folder->name,
                route('filament.admin.resources.gallery-folders.index'),
                [$folder->description, $folder->images->pluck('title')->all()],
            );
            $documents->put($document['id'], $document);
        }

        foreach (ArchiveLink::query()->with('folder:id,name')->get(['id', 'archive_folder_id', 'title', 'description']) as $link) {
            $document = $this->makeDocument(
                'admin-archive-link:'.$link->getKey(),
                'https://schema.org/DigitalDocument',
                'Arsip',
                $link->title,
                route('filament.admin.resources.archive-links.index'),
                [$link->folder?->name, $link->description],
            );
            $documents->put($document['id'], $document);
        }

        foreach (IncomingLetter::query()->get() as $letter) {
            $document = $this->makeDocument(
                'admin-incoming-letter:'.$letter->getKey(),
                'https://schema.org/Message',
                'Surat masuk',
                $letter->subject,
                route('filament.admin.resources.incoming-letters.index'),
                [$letter->sender, $letter->letter_number, $letter->classification, $letter->attachment, $letter->follow_up, $letter->letter_date?->translatedFormat('d F Y')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (OutgoingLetter::query()->get() as $letter) {
            $document = $this->makeDocument(
                'admin-outgoing-letter:'.$letter->getKey(),
                'https://schema.org/Message',
                'Surat keluar',
                $letter->letter_type === 'surat_keputusan' ? ($letter->about ?? $letter->number) : ($letter->subject ?? $letter->number),
                route('filament.admin.resources.outgoing-letters.index'),
                [$letter->number, $letter->classification, $letter->attachment, $letter->destination, $letter->notes, $letter->issued_at?->translatedFormat('d F Y')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (User::query()->withTrashed()->with('roles:id,name')->get(['id', 'name', 'email', 'jenis_user', 'nim', 'kampus', 'fakultas', 'program_studi', 'satuan', 'jabatan', 'nta', 'golongan', 'tingkatan', 'tahun_masuk_pramuka_usu', 'is_active']) as $member) {
            $document = $this->makeDocument(
                'admin-user:'.$member->getKey(),
                'https://schema.org/Person',
                'Data Pengguna',
                $member->name,
                route('filament.admin.resources.user-data.index'),
                [$member->email, $member->roles->pluck('name')->all(), $member->jenis_user?->value, $member->nim, $member->kampus, $member->fakultas, $member->program_studi, $member->satuan, $member->jabatan, $member->nta, $member->golongan, $member->tingkatan, $member->tahun_masuk_pramuka_usu, $member->is_active ? 'aktif' : 'nonaktif'],
            );
            $documents->put($document['id'], $document);
        }

        foreach (MembershipApplication::query()->get(['id', 'name', 'email', 'phone', 'applicant_type', 'other_college', 'status', 'birth_place', 'birth_date']) as $application) {
            $document = $this->makeDocument(
                'admin-membership-application:'.$application->getKey(),
                'https://schema.org/ApplyAction',
                'Pendaftaran',
                $application->name,
                route('filament.admin.resources.membership-applications.index'),
                [$application->email, $application->phone, $application->applicantTypeLabel(), $application->other_college, $application->status, $application->birth_place, $application->birth_date?->translatedFormat('d F Y')],
            );
            $documents->put($document['id'], $document);
        }

        foreach (MabigusMember::query()->get(['id', 'name', 'jabatan', 'nta']) as $member) {
            $document = $this->makeDocument(
                'admin-mabigus:'.$member->getKey(),
                'https://schema.org/Person',
                'Anggota Mabigus dan LPK',
                $member->name,
                route('filament.admin.resources.mabigus-members.index'),
                [$member->jabatan, $member->nta],
            );
            $documents->put($document['id'], $document);
        }

        foreach (NewsCategory::query()->get(['id', 'name', 'description', 'is_active']) as $category) {
            $document = $this->makeDocument(
                'admin-news-category:'.$category->getKey(),
                'https://schema.org/Thing',
                'Kategori Berita',
                $category->name,
                route('filament.admin.resources.news-categories.index'),
                [$category->description, $category->is_active ? 'aktif' : 'nonaktif'],
            );
            $documents->put($document['id'], $document);
        }

        foreach (HistoryPage::query()->get(['id', 'title', 'lead', 'content', 'is_active']) as $page) {
            $document = $this->makeDocument(
                'admin-history-page:'.$page->getKey(),
                'https://schema.org/WebPage',
                'Sejarah',
                $page->title,
                route('filament.admin.resources.history-pages.index'),
                [$page->lead, $page->content, $page->is_active ? 'aktif' : 'nonaktif'],
            );
            $documents->put($document['id'], $document);
        }

        foreach (Gallery::query()->with('folder:id,name')->get(['id', 'gallery_folder_id', 'title', 'album', 'description']) as $image) {
            $document = $this->makeDocument(
                'admin-gallery-image:'.$image->getKey(),
                'https://schema.org/Photograph',
                'Foto Galeri',
                $image->title,
                route('filament.admin.resources.gallery-folders.index'),
                [$image->album, $image->description, $image->folder?->name],
            );
            $documents->put($document['id'], $document);
        }

        foreach (ArchiveFolder::query()->with('links:id,archive_folder_id,title,description')->get(['id', 'name', 'description', 'files', 'file_names']) as $folder) {
            $document = $this->makeDocument(
                'admin-archive-folder:'.$folder->getKey(),
                'https://schema.org/Collection',
                'Arsip',
                $folder->name,
                route('filament.admin.resources.archive-folders.index'),
                [$folder->description, $folder->file_names, $folder->files, $folder->links->pluck('title')->all(), $folder->links->pluck('description')->all()],
            );
            $documents->put($document['id'], $document);
        }

        foreach (PresensiRecord::query()->with(['user:id,name,nta,satuan,jabatan', 'session:id,event_agenda_id,name,location', 'session.agenda:id,name'])
            ->orderByDesc('scanned_at')->get(['id', 'presensi_session_id', 'user_id', 'scanned_at', 'status', 'method']) as $record) {
            $document = $this->makeDocument(
                'admin-presensi-record:'.$record->getKey(),
                'https://schema.org/EventAttendanceModeEnumeration',
                'Rekapitulasi Presensi',
                $record->session?->name ?? $record->session?->agenda?->name ?? 'Presensi kegiatan',
                route('filament.admin.resources.presensi-sessions.index'),
                [$record->user?->name, $record->user?->nta, $record->user?->satuan, $record->user?->jabatan, $record->status, $record->method, $record->scanned_at?->translatedFormat('d F Y H:i:s'), $record->session?->location],
            );
            $documents->put($document['id'], $document);
        }

        foreach (Attendance::query()->with(['user:id,name,nta,satuan,jabatan', 'agenda:id,name,location'])
            ->orderByDesc('scanned_at')->get(['id', 'event_agenda_id', 'user_id', 'scanned_at', 'status', 'method']) as $record) {
            $document = $this->makeDocument(
                'admin-attendance-record:'.$record->getKey(),
                'https://schema.org/EventAttendanceModeEnumeration',
                'Rekapitulasi Presensi',
                $record->agenda?->name ?? 'Presensi kegiatan',
                route('filament.admin.resources.attendances.index'),
                [$record->user?->name, $record->user?->nta, $record->user?->satuan, $record->user?->jabatan, $record->status, $record->method, $record->scanned_at?->translatedFormat('d F Y H:i:s'), $record->agenda?->location],
            );
            $documents->put($document['id'], $document);
        }

        foreach (SiteSetting::query()->get(['id', 'setting_key', 'setting_group', 'label', 'setting_type', 'setting_value', 'is_public']) as $setting) {
            $document = $this->makeDocument(
                'admin-site-setting:'.$setting->getKey(),
                'https://schema.org/PropertyValue',
                'Pengaturan',
                $setting->label,
                route('filament.admin.resources.site-settings.index'),
                [$setting->setting_key, $setting->setting_group, $setting->setting_type, $setting->setting_value, $setting->is_public ? 'publik' : 'internal'],
            );
            $documents->put($document['id'], $document);
        }

        foreach ([
            ['dashboard', 'Dasbor Admin', '/admin', 'ringkasan, statistik, kunjungan website'],
            ['attendance-recap', 'Rekapitulasi Kegiatan', '/admin/attendance-recap', 'rekap kegiatan, hadir, tidak hadir, detail'],
            ['attendance-matrix', 'Rekapitulasi Presensi', '/admin/attendance-matrix', 'matriks presensi bulanan, persentase keaktifan'],
            ['presensi-sessions', 'Presensi', '/admin/presensi-sessions', 'sesi presensi, qr presensi, lokasi, radius'],
            ['users', 'Data Pengguna', '/admin/user-data', 'data pengguna, anggota, pembina, peserta didik'],
            ['user-accounts', 'Pengguna', '/admin/users', 'akun pengguna, peran, hak akses'],
            ['registrasi', 'Pendaftaran', '/admin/membership-applications', 'pendaftaran anggota, status pendaftaran'],
            ['heregistrasi', 'Heregistrasi', '/admin/heregistration-campaigns', 'heregistrasi, pembaruan data anggota'],
            ['surat', 'Manajemen Surat', '/admin/incoming-letters', 'surat masuk, surat keluar'],
            ['arsip', 'Arsip', '/admin/archive-folders', 'folder arsip, berkas, tautan arsip'],
            ['pengaturan', 'Pengaturan', '/admin/site-settings', 'pengaturan situs, ambang keaktifan, konfigurasi konten'],
        ] as [$id, $title, $path, $keywords]) {
            $document = $this->makeDocument(
                'admin-page:'.$id,
                'https://schema.org/WebPage',
                'Panel Admin',
                $title,
                url($path),
                [$keywords],
            );
            $documents->put($document['id'], $document);
        }

        return $documents->values()->all();
    }

    /**
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function documents(bool $includeArchives): array
    {
        $version = (int) Cache::get(self::CACHE_VERSION_KEY, 1);
        $cacheKey = self::DOCUMENT_CACHE_KEY.'.'.$version.($includeArchives ? '.authenticated' : '.public');

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(3),
            fn (): array => $this->buildDocuments($includeArchives),
        );
    }

    public function invalidate(): void
    {
        Cache::put(self::CACHE_VERSION_KEY, (int) Cache::get(self::CACHE_VERSION_KEY, 1) + 1, now()->addYear());
    }

    /**
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function buildDocuments(bool $includeArchives): array
    {
        $documents = [];
        /** @var EloquentCollection<string, SiteSetting> $settings */
        $settings = SiteSetting::query()
            ->public()
            ->whereIn('setting_key', [
                'about_mission',
                'about_vision',
                'contact_email',
                'footer_social_links',
                'home_quote_author',
                'home_quote_text',
                'site_name',
            ])
            ->get()
            ->keyBy('setting_key');

        $settingText = fn (string $key, string $default = ''): string => $this->flattenText(
            $settings->get($key)?->value ?? $default,
        );

        $documents[] = $this->makeDocument(
            'page:home',
            'https://schema.org/WebPage',
            'Beranda',
            'Pramuka USU',
            route('home'),
            [
                $settingText('site_name', 'Pramuka USU'),
                $settingText('home_quote_text'),
                $settingText('home_quote_author'),
            ],
        );

        $documents[] = $this->makeDocument(
            'page:about',
            'https://schema.org/AboutPage',
            'Tentang',
            'Tentang Pramuka USU',
            route('about').'#anggota',
            [
                'Profil organisasi Pramuka Universitas Sumatera Utara',
                'Organisasi pembinaan karakter, kepemimpinan, dan pengabdian.',
                'Majelis Pembimbing Gugus Depan dan LPK, Gugus Depan, Ambalan, Racana, Tamu',
                'Visi '.$settingText('about_vision', 'Menjadi wadah Pramuka kampus yang unggul, beretika, dan berpengaruh dalam pembangunan karakter bangsa.'),
                'Misi '.$settingText('about_mission', 'Membina kader berjiwa luhur, disiplin, mandiri, dan berbakti kepada masyarakat.'),
            ],
        );

        $historyPage = HistoryPage::query()
            ->active()
            ->orderByDesc('updated_at')
            ->first();

        $documents[] = $this->makeDocument(
            'page:history',
            'https://schema.org/WebPage',
            'Sejarah',
            $historyPage?->title ?? 'Sejarah Pramuka USU',
            route('history'),
            [
                $historyPage?->lead ?? 'Perjalanan Gerakan Pramuka di Universitas Sumatera Utara.',
                $historyPage?->content ?? 'Sejarah organisasi dan kegiatan kepramukaan.',
            ],
        );

        /** @var EloquentCollection<int, GoogleForm> $googleForms */
        $googleForms = GoogleForm::query()
            ->available()
            ->orderBy('starts_at')
            ->get(['id', 'name', 'description', 'starts_at', 'ends_at']);

        $documents[] = $this->makeDocument(
            'page:forms',
            'https://schema.org/CollectionPage',
            'Forms',
            'Forms dan Formulir Online',
            route('forms.index'),
            ['Pendaftaran dan registrasi online Pramuka USU.'],
        );

        foreach ($googleForms as $googleForm) {
            $documents[] = $this->makeDocument(
                'form:'.$googleForm->getKey(),
                'https://schema.org/Form',
                'Forms',
                $googleForm->name,
                route('forms.show', ['googleForm' => $googleForm->getKey()]),
                [
                    $googleForm->description,
                    $googleForm->starts_at?->translatedFormat('d F Y H:i'),
                    $googleForm->ends_at?->translatedFormat('d F Y H:i'),
                    'formulir pendaftaran registrasi Google Forms',
                ],
            );
        }

        $documents[] = $this->makeDocument(
            'page:agenda',
            'https://schema.org/CollectionPage',
            'Agenda',
            'Agenda dan Jadwal Kegiatan',
            route('agenda.index'),
            ['Agenda, jadwal, kegiatan, acara, latihan, dan pertemuan Pramuka USU.'],
        );

        $documents[] = $this->makeDocument(
            'page:gallery',
            'https://schema.org/ImageGallery',
            'Galeri',
            'Galeri Foto dan Dokumentasi',
            route('gallery.index'),
            ['Galeri, foto, album, dan dokumentasi kegiatan Pramuka USU.'],
        );

        $socialLinks = $settings->get('footer_social_links')?->value ?? [];
        $documents[] = $this->makeDocument(
            'page:contact',
            'https://schema.org/ContactPage',
            'Kontak',
            'Kontak Pramuka USU',
            route('contact'),
            [
                'Hubungi Pramuka USU melalui email dan media sosial.',
                $settingText('contact_email', 'pramuka@usu.ac.id'),
                $this->flattenText($socialLinks),
            ],
        );

        /** @var EloquentCollection<string, NewsPost> $newsPosts */
        $newsPosts = NewsPost::query()
            ->published()
            ->with(['category:id,name,slug', 'author:id,name'])
            ->select(['id', 'slug', 'news_category_id', 'author_id', 'title', 'excerpt', 'content', 'published_at'])
            ->orderByDesc('published_at')
            ->get();

        foreach ($newsPosts as $post) {
            $documents[] = $this->makeDocument(
                'news:'.$post->getKey(),
                'https://schema.org/NewsArticle',
                'Berita',
                $post->title,
                route('news.show', ['slug' => $post->slug]),
                [
                    $post->category?->name,
                    $post->author?->name,
                    $post->published_at?->translatedFormat('d F Y'),
                    $post->excerpt,
                    $post->content,
                ],
            );
        }

        /** @var EloquentCollection<string, EventAgenda> $agendas */
        $agendas = EventAgenda::query()
            ->published()
            ->with('creator:id,name')
            ->select(['id', 'slug', 'created_by', 'name', 'location', 'type', 'organizer', 'description', 'starts_at', 'ends_at', 'status'])
            ->orderByDesc('starts_at')
            ->get();

        foreach ($agendas as $agenda) {
            $documents[] = $this->makeDocument(
                'agenda:'.$agenda->getKey(),
                'https://schema.org/Event',
                'Agenda',
                $agenda->name,
                route('agenda.show', ['eventAgenda' => $agenda->slug]),
                [
                    $agenda->location,
                    $agenda->type,
                    $agenda->organizer,
                    $agenda->starts_at?->translatedFormat('d F Y H:i'),
                    $agenda->ends_at?->translatedFormat('d F Y H:i'),
                    $agenda->creator?->name ?? 'Admin',
                    $agenda->status,
                    $agenda->description,
                ],
            );
        }

        /** @var EloquentCollection<string, Gallery> $galleries */
        $galleries = Gallery::query()
            ->with('uploader:id,name')
            ->select(['id', 'uploaded_by', 'title', 'album', 'description'])
            ->orderByDesc('created_at')
            ->get();

        foreach ($galleries as $gallery) {
            $documents[] = $this->makeDocument(
                'gallery:'.$gallery->getKey(),
                'https://schema.org/ImageObject',
                'Galeri',
                $gallery->title,
                route('gallery.show', ['gallery' => $gallery->getKey()]),
                [$gallery->album ?? 'Umum', $gallery->uploader?->name ?? 'Admin', $gallery->description ?? 'Tidak ada deskripsi.'],
            );
        }

        $documents[] = $this->makeDocument(
            'page:archive',
            'https://schema.org/CollectionPage',
            'Arsip',
            'Arsip Pramuka USU',
            route('archive.index'),
            ['Dokumen, berkas, file, dan tautan arsip organisasi.'],
        );

        if ($includeArchives) {
            /** @var EloquentCollection<int, ArchiveFolder> $archiveFolders */
            $archiveFolders = ArchiveFolder::query()
                ->with('links:id,archive_folder_id,title,url,description')
                ->orderBy('name')
                ->get(['id', 'name', 'description', 'files']);

            foreach ($archiveFolders as $folder) {
                $folderUrl = route('archive.index');
                $documents[] = $this->makeDocument(
                    'archive-folder:'.$folder->getKey(),
                    'https://schema.org/Collection',
                    'Arsip',
                    $folder->name,
                    $folderUrl,
                    [$folder->description, 'folder arsip dokumen berkas'],
                );

                foreach ($folder->files ?? [] as $fileIndex => $filePath) {
                    if (! is_string($filePath) || blank($filePath)) {
                        continue;
                    }

                    $documents[] = $this->makeDocument(
                        'archive-file:'.$folder->getKey().':'.$fileIndex,
                        'https://schema.org/DigitalDocument',
                        'Arsip',
                        $folder->file_names[$filePath] ?? basename($filePath),
                        $folderUrl,
                        [$folder->name, $folder->description, 'dokumen berkas arsip'],
                    );
                }

                foreach ($folder->links as $link) {
                    $documents[] = $this->makeDocument(
                        'archive-link:'.$link->getKey(),
                        'https://schema.org/CreativeWork',
                        'Arsip',
                        $link->title,
                        $link->url,
                        [$folder->name, $folder->description, $link->description, 'tautan dokumen arsip'],
                    );
                }
            }
        }

        $unitCategories = ['Gugus Depan', 'Ambalan', 'Racana'];
        $teamMembers = User::query()
            ->active()
            ->where(function ($query): void {
                $query->whereNull('jenis_user')
                    ->orWhere('jenis_user', '!=', UserKind::Tamu->value);
            })
            ->whereNotNull('satuan')
            ->where('satuan', '!=', '')
            ->where(function ($query) use ($unitCategories): void {
                foreach ($unitCategories as $prefix) {
                    $query->orWhere('satuan', 'like', $prefix.'%');
                }
            })
            ->get(['id', 'uuid', 'name', 'satuan', 'jabatan']);

        foreach ($teamMembers as $member) {
            $category = collect($unitCategories)
                ->first(fn (string $prefix): bool => Str::startsWith((string) $member->satuan, $prefix)) ?? 'Anggota';

            $documents[] = $this->makeDocument(
                'member:'.$member->getKey(),
                'https://schema.org/Person',
                $category,
                $member->name,
                route('about', ['kategori' => $category]).'#anggota',
                [$member->jabatan, $member->satuan],
            );
        }

        /** @var EloquentCollection<string, User> $guests */
        $guests = User::query()
            ->active()
            ->where('jenis_user', UserKind::Tamu->value)
            ->get(['id', 'name', 'satuan', 'jabatan']);

        foreach ($guests as $member) {
            $documents[] = $this->makeDocument(
                'guest:'.$member->getKey(),
                'https://schema.org/Person',
                'Tamu',
                $member->name,
                route('about', ['kategori' => 'Tamu']).'#anggota',
                [$member->jabatan, $member->satuan],
            );
        }

        /** @var EloquentCollection<int, MabigusMember> $mabigusMembers */
        $mabigusMembers = MabigusMember::query()
            ->orderBy('name')
            ->get(['id', 'name', 'jabatan', 'nta']);

        foreach ($mabigusMembers as $member) {
            $documents[] = $this->makeDocument(
                'mabigus:'.$member->getKey(),
                'https://schema.org/Person',
                'Majelis Pembimbing Gugus Depan dan LPK',
                $member->name,
                route('about', ['kategori' => 'Majelis Pembimbing Gugus Depan dan LPK']).'#anggota',
                [$member->jabatan, $member->nta, 'Anggota Mabigus dan LPK'],
            );
        }

        return $documents;
    }

    /**
     * @param  array<int, mixed>  $content
     * @return array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}
     */
    private function makeDocument(
        string $id,
        string $type,
        string $section,
        string $title,
        string $url,
        array $content,
    ): array {
        $searchText = $this->flattenText(array_merge([$title, $section], $content));

        return [
            'id' => $id,
            'subject' => 'urn:pramuka:content:'.rawurlencode($id),
            'type' => $type,
            'section' => $section,
            'title' => $this->flattenText($title),
            'snippet' => Str::limit($this->flattenText($content), 180),
            'url' => $url,
            'search_text' => $searchText,
        ];
    }

    private function flattenText(mixed $value): string
    {
        if (is_array($value)) {
            $value = implode(' ', array_map(
                fn (mixed $item): string => $this->flattenText($item),
                array_values($value),
            ));
        } elseif (! is_scalar($value)) {
            return '';
        }

        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    /**
     * @return array<int, string>
     */
    private function queryWords(string $query): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', Str::lower($query), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $stopWords = ['dan', 'dari', 'di', 'ke', 'yang', 'untuk', 'dengan', 'atau', 'ini', 'itu', 'apa', 'bagaimana'];

        return array_values(array_unique(array_filter(
            $words,
            static fn (string $word): bool => mb_strlen($word) > 1 && ! in_array($word, $stopWords, true),
        )));
    }

    /**
     * @return array<int, string>
     */
    private function queryTerms(string $query): array
    {
        $normalizedQuery = trim(preg_replace('/\s+/u', ' ', Str::lower($query)) ?? '');
        $words = $this->queryWords($query);

        if ($words === []) {
            return [];
        }

        $terms = $words;

        if (count($words) > 1) {
            $terms[] = $normalizedQuery;
        }

        foreach (self::SEMANTIC_GROUPS as $group) {
            $normalizedGroup = array_map(Str::lower(...), $group);
            $matchesGroup = collect($normalizedGroup)->contains(
                fn (string $term): bool => str_contains(' '.$normalizedQuery.' ', ' '.$term.' '),
            );

            if ($matchesGroup) {
                $terms = [...$terms, ...$normalizedGroup];
            }
        }

        return array_slice(array_values(array_unique($terms)), 0, 40);
    }

    /**
     * @param  array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>  $documents
     * @param  array<int, string>  $terms
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function queryLocalGraph(array $documents, array $terms): array
    {
        return array_values(array_filter(
            $documents,
            fn (array $document): bool => $this->matchesTerms($document['search_text'], $terms),
        ));
    }

    /**
     * @param  array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>  $documents
     * @param  array<int, string>  $terms
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function querySparqlStore(array $documents, array $terms, string $graph): array
    {
        $store = $this->createSparqlStore();
        $this->syncSparqlGraph($store, $documents, $graph);
        $documentBySubject = collect($documents)->keyBy('subject');
        $rows = $store->query($this->buildSparqlQuery($terms, $graph), 'rows');
        $this->throwOnSparqlErrors($store->getErrors());

        if (! is_array($rows)) {
            throw new RuntimeException('The semantic search store returned an invalid SPARQL result.');
        }

        $matches = [];

        foreach ($rows as $row) {
            $document = $documentBySubject->get($row['subject'] ?? '');

            if ($document !== null) {
                $matches[] = $document;
            }
        }

        return $matches;
    }

    /**
     * @param  array<int, string>  $terms
     */
    private function buildSparqlQuery(array $terms, string $graph): string
    {
        $tokens = array_values(array_unique(array_merge(...array_map(
            fn (string $term): array => $this->queryWords($term),
            $terms,
        ))));

        if ($tokens === []) {
            return '';
        }

        $tokenValues = implode(' ', array_map(
            static fn (string $token): string => json_encode($token, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $tokens,
        ));
        $query = sprintf(
            <<<'SPARQL'
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
PREFIX schema: <https://schema.org/>
PREFIX ps: <urn:pramuka:search#>
SELECT DISTINCT ?subject
FROM <%s>
WHERE {
    ?subject rdf:type schema:CreativeWork ;
        ps:token ?token .
    VALUES ?token { %s }
}
LIMIT %d
SPARQL,
            $graph,
            $tokenValues,
            self::SPARQL_RESULT_LIMIT,
        );

        return $query;
    }

    private function createSparqlStore(): object
    {
        $connection = DB::connection()->getConfig();

        if (blank($connection['database'] ?? null)) {
            throw new RuntimeException('The SPARQL search store requires a configured database name.');
        }

        $store = \ARC2::getStore([
            'db_adapter' => 'pdo',
            'db_pdo_protocol' => 'mysql',
            'db_host' => $connection['host'] ?? '127.0.0.1',
            'db_port' => $connection['port'] ?? 3306,
            'db_name' => $connection['database'],
            'db_user' => $connection['username'] ?? '',
            'db_pwd' => $connection['password'] ?? '',
            'db_table_prefix' => 'pramuka_search',
            'store_name' => 'public_content',
        ]);

        if (! $store->createDBCon()) {
            $this->throwOnSparqlErrors($store->getErrors());
            throw new RuntimeException('The semantic search SPARQL database connection could not be opened.');
        }

        if (! $store->isSetUp()) {
            $store->setUp();
            $this->throwOnSparqlErrors($store->getErrors());
        }

        return $store;
    }

    /**
     * @param  array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>  $documents
     */
    private function syncSparqlGraph(object $store, array $documents, string $graph): void
    {
        $graphHash = hash('sha256', serialize($documents));
        $graphHashCacheKey = self::GRAPH_HASH_CACHE_KEY.'.'.hash('sha256', $graph);

        if (Cache::get($graphHashCacheKey) === $graphHash) {
            return;
        }

        $store->delete('', $graph);
        $this->throwOnSparqlErrors($store->getErrors());

        $triples = [];

        foreach ($documents as $document) {
            $subject = $document['subject'];
            $triples[] = $this->triple($subject, 'http://www.w3.org/1999/02/22-rdf-syntax-ns#type', 'https://schema.org/CreativeWork', true);
            $triples[] = $this->triple($subject, 'https://schema.org/additionalType', $document['type'], true);
            $triples[] = $this->triple($subject, 'https://schema.org/name', $document['title']);
            $triples[] = $this->triple($subject, 'https://schema.org/description', $document['snippet']);
            $triples[] = $this->triple($subject, 'https://schema.org/url', $document['url'], true);
            $triples[] = $this->triple($subject, 'urn:pramuka:search#section', $document['section']);
            foreach (array_unique($this->queryWords($document['search_text'])) as $token) {
                $triples[] = $this->triple($subject, 'urn:pramuka:search#token', $token);
            }
        }

        foreach (array_chunk($triples, 250) as $tripleBatch) {
            $store->insert($tripleBatch, $graph);
            $this->throwOnSparqlErrors($store->getErrors());
        }

        Cache::put($graphHashCacheKey, $graphHash, now()->addDay());
    }

    /**
     * @return array<int, string>
     */
    private function splitSearchText(string $text): array
    {
        $textLength = strlen($text);

        if ($textLength <= self::SEARCH_TEXT_CHUNK_BYTES) {
            return [$text];
        }

        $chunks = [];

        for ($offset = 0; $offset < $textLength;) {
            $chunk = mb_strcut($text, $offset, self::SEARCH_TEXT_CHUNK_BYTES, 'UTF-8');

            if ($chunk === '') {
                throw new RuntimeException('A public content item could not be encoded for the SPARQL search index.');
            }

            $chunks[] = $chunk;
            $nextOffset = $offset + strlen($chunk);

            if ($nextOffset >= $textLength) {
                break;
            }

            $offset = max($offset + 1, $nextOffset - self::SEARCH_TEXT_OVERLAP_BYTES);
        }

        return array_values(array_unique($chunks));
    }

    /**
     * @return array<string, string>
     */
    private function triple(string $subject, string $predicate, string $object, bool $objectIsUri = false): array
    {
        return [
            's' => $subject,
            's_type' => 'uri',
            'p' => $predicate,
            'p_type' => 'uri',
            'o' => $object,
            'o_type' => $objectIsUri ? 'uri' : 'literal',
        ];
    }

    /**
     * @param  array<int, string>  $errors
     */
    private function throwOnSparqlErrors(array $errors): void
    {
        if ($errors === []) {
            return;
        }

        logger()->error('Public semantic search SPARQL query failed.', ['errors' => $errors]);

        throw new RuntimeException('The semantic search service could not complete the SPARQL query.');
    }

    /**
     * @param  array<int, string>  $terms
     */
    private function matchesTerms(string $text, array $terms): bool
    {
        foreach ($terms as $term) {
            if ($this->containsTerm($text, $term)) {
                return true;
            }
        }

        return false;
    }

    private function containsTerm(string $text, string $term): bool
    {
        $pattern = preg_quote($term, '/');
        $pattern = preg_replace('/\s+/u', '\\s+', $pattern) ?? $pattern;

        return preg_match('/(?<![\p{L}\p{N}])'.$pattern.'(?![\p{L}\p{N}])/iu', $text) === 1;
    }

    /**
     * @param  array<int, string>  $queryWords
     * @param  array<int, string>  $terms
     * @param  array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}  $document
     */
    private function scoreDocument(array $document, string $query, array $queryWords, array $terms): int
    {
        $title = Str::lower($document['title']);
        $text = Str::lower($document['search_text']);
        $normalizedQuery = trim(preg_replace('/\s+/u', ' ', Str::lower($query)) ?? '');
        $score = str_contains($title, $normalizedQuery) ? 30 : 0;
        $matchedWords = 0;

        foreach ($queryWords as $word) {
            if ($this->containsTerm($title, $word)) {
                $score += 12;
                $matchedWords++;
            } elseif ($this->containsTerm($text, $word)) {
                $score += 4;
                $matchedWords++;
            }
        }

        if ($queryWords !== [] && $matchedWords === count($queryWords)) {
            $score += 8;
        }

        foreach ($terms as $term) {
            if (! in_array($term, $queryWords, true) && $this->containsTerm($text, $term)) {
                $score++;
            }
        }

        return $score;
    }
}
