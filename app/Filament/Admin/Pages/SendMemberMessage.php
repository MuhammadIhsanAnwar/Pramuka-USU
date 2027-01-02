<?php

namespace App\Filament\Admin\Pages;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Mail\AdminMemberMessageMail;
use App\Models\AdminMemberMessage;
use App\Models\User;
use App\Notifications\AdminMemberMessageReceived;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use Throwable;
use UnitEnum;

class SendMemberMessage extends Page
{
    use InteractsWithForms;
    use WithPagination;

    protected static bool $shouldRegisterNavigation = true;

    protected static ?string $title = 'Riwayat Pesan';

    protected static ?string $slug = 'kirim-pesan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Kirim Pesan';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.admin.pages.send-member-message';

    public ?array $data = [];

    public bool $showComposer = false;

    public function mount(): void
    {
        $this->showComposer = request()->boolean('compose');
        $this->form->fill([
            'recipient_type' => 'all',
            'recipient_ids' => [],
            'subject' => '',
            'body' => '',
            'attachments' => [],
            'attachment_batch_id' => (string) Str::uuid(),
        ]);
    }

    public function startComposing(): void
    {
        $this->redirect(url('/admin/kirim-pesan?compose=1'), navigate: true);
    }

    public function returnToHistory(): void
    {
        $this->redirect(url('/admin/kirim-pesan'), navigate: true);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Penerima')
                    ->description('Pesan dikirim melalui email dan muncul di notifikasi akun penerima.')
                    ->schema([
                        Select::make('recipient_type')
                            ->label('Sasaran')
                            ->native(false)
                            ->options([
                                'all' => 'Semua anggota aktif',
                                'pembina' => 'Pembina',
                                'peserta_didik' => 'Peserta Didik',
                                'specific' => 'Akun tertentu',
                            ])
                            ->default('all')
                            ->live()
                            ->required(),
                        Select::make('recipient_ids')
                            ->label('Pilih akun penerima')
                            ->native(false)
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(fn (): array => self::recipientQuery()
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (User $user): array => [
                                    $user->getKey() => $user->name.' — '.$user->email,
                                ])
                                ->all())
                            ->visible(fn (Get $get): bool => $get('recipient_type') === 'specific')
                            ->required(fn (Get $get): bool => $get('recipient_type') === 'specific')
                            ->helperText('Pilih satu atau beberapa akun aktif. Admin tidak ditampilkan sebagai penerima.'),
                    ])
                    ->columns(2),
                Section::make('Isi Email')
                    ->schema([
                        TextInput::make('subject')
                            ->label('Subjek')
                            ->required()
                            ->maxLength(250)
                            ->columnSpanFull(),
                        Hidden::make('attachment_batch_id')
                            ->default(fn (): string => (string) Str::uuid())
                            ->required(),
                        RichEditor::make('body')
                            ->label('Pesan')
                            ->required()
                            ->fileAttachmentsDirectory('pesan-admin/isi')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsVisibility('public')
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike', 'link'],
                                ['h2', 'h3'],
                                ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                ['blockquote', 'bulletList', 'orderedList'],
                                ['table', 'attachFiles'],
                                ['undo', 'redo'],
                            ])
                            ->columnSpanFull(),
                        FileUpload::make('attachments')
                            ->label('Lampiran')
                            ->multiple()
                            ->maxFiles(5)
                            ->maxSize(10240)
                            ->disk('public_storage')
                            ->directory(fn (Get $get): string => self::attachmentDirectory($get))
                            ->visibility('public')
                            ->getUploadedFileNameForStorageUsing(
                                fn (FileUpload $component, $file, Get $get): string => self::attachmentFileName($file, $get),
                            )
                            ->acceptedFileTypes([
                                'image/jpeg', 'image/png', 'image/webp', 'image/gif',
                                'application/pdf', 'text/plain',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                'application/zip',
                            ])
                            ->storeFileNamesIn('attachment_names')
                            ->helperText('Maksimal 5 berkas, masing-masing hingga 10 MB. Foto dapat ditambahkan ke isi email melalui editor.'),
                    ]),
            ]);
    }

    public function sendMessage(): void
    {
        $data = $this->form->getState();

        validator($data, [
            'recipient_type' => ['required', 'in:all,pembina,peserta_didik,specific'],
            'recipient_ids' => ['required_if:recipient_type,specific', 'array'],
            'recipient_ids.*' => ['integer', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:250'],
            'body' => ['required', 'string'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['string'],
        ])->validate();

        $recipients = self::recipientQuery()
            ->when($data['recipient_type'] === 'pembina', fn (Builder $query) => $query->where('jenis_user', UserKind::Pembina->value))
            ->when($data['recipient_type'] === 'peserta_didik', fn (Builder $query) => $query->where('jenis_user', UserKind::PesertaDidik->value))
            ->when($data['recipient_type'] === 'specific', fn (Builder $query) => $query->whereKey($data['recipient_ids'] ?? []))
            ->get();

        if ($recipients->isEmpty()) {
            FilamentNotification::make()
                ->title('Penerima tidak ditemukan')
                ->body('Pilih sasaran yang memiliki akun aktif dan alamat email.')
                ->warning()
                ->send();

            return;
        }

        $attachments = collect($data['attachments'] ?? [])
            ->filter(fn (string $path): bool => Storage::disk('public_storage')->exists($path))
            ->map(fn (string $path, int|string $key): array => [
                'path' => $path,
                'name' => data_get($data, 'attachment_names.'.$key) ?: basename($path),
            ])
            ->values()
            ->all();

        $senderAddress = (string) config('mail.from.address');
        $sentEmails = collect();
        $failedBatches = 0;

        foreach ($recipients->pluck('email')->filter()->unique()->chunk(40) as $emailBatch) {
            try {
                Mail::to($senderAddress)
                    ->bcc($emailBatch->all())
                    ->send(new AdminMemberMessageMail($data['subject'], $data['body'], $attachments));
                $sentEmails = $sentEmails->merge($emailBatch);
            } catch (Throwable $exception) {
                report($exception);
                $failedBatches++;
            }
        }

        if ($sentEmails->isEmpty()) {
            FilamentNotification::make()
                ->title('Email belum berhasil dikirim')
                ->body('Periksa konfigurasi email atau lampiran, lalu coba kembali.')
                ->danger()
                ->send();

            return;
        }

        $successfulRecipients = $recipients->filter(
            fn (User $user): bool => $sentEmails->contains($user->email),
        );

        $inlineFiles = $this->inlineBodyFiles($data['body']);
        $storedFiles = collect($attachments)
            ->map(fn (array $file): array => ['disk' => 'public_storage', 'path' => $file['path']])
            ->merge($inlineFiles)
            ->unique(fn (array $file): string => $file['disk'].'|'.$file['path'])
            ->values()
            ->all();

        $savedMessage = null;

        if ($successfulRecipients->isNotEmpty()) {
            $savedMessage = AdminMemberMessage::query()->create([
                'sent_by' => auth()->id(),
                'recipient_type' => $data['recipient_type'],
                'subject' => $data['subject'],
                'body' => $data['body'],
                'recipients' => $successfulRecipients
                    ->map(fn (User $user): array => [
                        'id' => (string) $user->getKey(),
                        'name' => $user->name,
                        'email' => $user->email,
                    ])
                    ->values()
                    ->all(),
                'attachments' => $attachments,
                'stored_files' => $storedFiles,
                'recipient_count' => $successfulRecipients->count(),
                'sent_at' => now(),
            ]);

            $savedMessage->deliveries()->createMany(
                $successfulRecipients->map(fn (User $user): array => [
                    'user_id' => $user->getKey(),
                ])->all(),
            );
        }

        if ($savedMessage !== null) {
            Notification::send($successfulRecipients, new AdminMemberMessageReceived(
                messageId: (int) $savedMessage->getKey(),
            ));
        }

        $notification = FilamentNotification::make()
            ->title($failedBatches === 0 ? 'Pesan berhasil dikirim' : 'Sebagian pesan berhasil dikirim')
            ->body('Email dan notifikasi akun terkirim ke '.$successfulRecipients->count().' penerima.'
                .($failedBatches > 0 ? ' Ada '.$failedBatches.' kelompok email yang gagal.' : ''));

        $failedBatches === 0 ? $notification->success() : $notification->warning();
        $notification->send();

        if ($failedBatches === 0) {
            $this->form->fill([
                'recipient_type' => 'all',
                'recipient_ids' => [],
                'subject' => '',
                'body' => '',
                'attachments' => [],
                'attachment_batch_id' => (string) Str::uuid(),
            ]);
        }
    }

    public function messageHistory()
    {
        return AdminMemberMessage::query()
            ->with('sender')
            ->latest('sent_at')
            ->paginate(10);
    }

    public function deleteMessageHistory(int $messageId): void
    {
        AdminMemberMessage::query()->findOrFail($messageId)->delete();
        $this->resetPage();

        FilamentNotification::make()
            ->title('Riwayat pesan dihapus')
            ->body('Catatan pengiriman dan lampiran terkait telah dihapus.')
            ->success()
            ->send();
    }

    private static function recipientQuery(): Builder
    {
        return User::query()
            ->active()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->whereDoesntHave('roles', fn (Builder $query): Builder => $query->where('name', RoleName::Admin->value));
    }

    /** @return array<int, array{disk: string, path: string}> */
    private function inlineBodyFiles(string $body): array
    {
        preg_match_all('/(?:src|href)\s*=\s*["\']([^"\']+)["\']/i', $body, $matches);
        $files = [];

        foreach ($matches[1] ?? [] as $url) {
            $path = parse_url(html_entity_decode($url), PHP_URL_PATH);

            if (! is_string($path) || ! str_contains($path, '/storage/pesan-admin/isi/')) {
                continue;
            }

            $storedPath = substr($path, strpos($path, '/storage/') + strlen('/storage/'));

            if ($storedPath !== '') {
                $files[] = ['disk' => 'public', 'path' => $storedPath];
            }
        }

        return $files;
    }

    private static function attachmentDirectory(Get $get): string
    {
        $subject = self::shortSubject((string) ($get('subject') ?? 'pesan'));
        $recipient = self::shortRecipientLabel($get);
        $batchId = Str::slug((string) ($get('attachment_batch_id') ?? '')) ?: Str::lower(Str::random(8));

        return 'lampiran_pesan/'.$subject.'-'.$recipient.'-'.$batchId;
    }

    private static function attachmentFileName(mixed $file, Get $get): string
    {
        $extension = strtolower((string) ($file?->getClientOriginalExtension() ?: 'bin'));
        $extension = preg_replace('/[^a-z0-9]+/', '', $extension) ?: 'bin';

        return self::shortSubject((string) ($get('subject') ?? 'pesan'))
            .'-'.self::shortRecipientLabel($get)
            .'-'.Str::lower(Str::random(8))
            .'.'.$extension;
    }

    private static function shortSubject(string $subject): string
    {
        return Str::limit(Str::slug(trim($subject)) ?: 'pesan', 38, '') ?: 'pesan';
    }

    private static function shortRecipientLabel(Get $get): string
    {
        $recipientType = (string) ($get('recipient_type') ?? 'all');

        if ($recipientType !== 'specific') {
            return match ($recipientType) {
                'pembina' => 'pembina',
                'peserta_didik' => 'peserta-didik',
                default => 'semua-anggota',
            };
        }

        $recipientIds = array_values(array_filter((array) ($get('recipient_ids') ?? [])));
        $names = User::query()
            ->whereKey($recipientIds)
            ->orderBy('name')
            ->limit(3)
            ->pluck('name')
            ->map(fn (string $name): string => Str::slug($name))
            ->all();

        if ($names === []) {
            return 'akun-terpilih';
        }

        $label = implode('-', array_slice($names, 0, 2));

        return count($recipientIds) > 2 ? $label.'-dan-lainnya' : $label;
    }
}
