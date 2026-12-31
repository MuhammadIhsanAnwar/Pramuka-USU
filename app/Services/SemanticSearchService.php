<?php

namespace App\Services;

use App\Enums\UserKind;
use App\Models\ArchiveFolder;
use App\Models\EventAgenda;
use App\Models\Gallery;
use App\Models\GoogleForm;
use App\Models\HistoryPage;
use App\Models\MabigusMember;
use App\Models\NewsPost;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class SemanticSearchService
{
    private const PUBLIC_CONTENT_GRAPH = 'urn:pramuka:public-content';

    private const AUTHENTICATED_CONTENT_GRAPH = 'urn:pramuka:authenticated-content';

    private const DOCUMENT_CACHE_KEY = 'public.semantic-search.documents.v2';

    private const GRAPH_HASH_CACHE_KEY = 'public.semantic-search.graph-hash.v2';

    private const SEARCH_LIMIT = 24;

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
    public function search(string $query): array
    {
        $query = trim($query);
        $queryTerms = $this->queryTerms($query);

        if ($queryTerms === []) {
            return [];
        }

        $canSeeArchives = Auth::check();
        $documents = $this->documents($canSeeArchives);
        $driver = DB::connection()->getDriverName();

        $matches = in_array($driver, ['mysql', 'mariadb'], true)
            ? $this->querySparqlStore(
                $documents,
                $queryTerms,
                $canSeeArchives ? self::AUTHENTICATED_CONTENT_GRAPH : self::PUBLIC_CONTENT_GRAPH,
            )
            : $this->queryLocalGraph($documents, $queryTerms);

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
    }

    /**
     * @return array<int, array{id: string, subject: string, type: string, section: string, title: string, snippet: string, url: string, search_text: string}>
     */
    private function documents(bool $includeArchives): array
    {
        $cacheKey = self::DOCUMENT_CACHE_KEY.($includeArchives ? '.authenticated' : '.public');

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(3),
            fn (): array => $this->buildDocuments($includeArchives),
        );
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
                        basename($filePath),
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
SELECT DISTINCT ?subject ?section ?title ?snippet ?url
FROM <%s>
WHERE {
    ?subject rdf:type schema:CreativeWork ;
        schema:name ?title ;
        schema:description ?snippet ;
        schema:url ?url ;
        ps:section ?section ;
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
