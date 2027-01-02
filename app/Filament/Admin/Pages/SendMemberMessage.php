<?php

namespace App\Filament\Admin\Pages;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Mail\AdminMemberMessageMail;
use App\Models\User;
use App\Notifications\AdminMemberMessageReceived;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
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
use Throwable;
use UnitEnum;

class SendMemberMessage extends Page
{
    use InteractsWithForms;

    protected static bool $shouldRegisterNavigation = true;

    protected static ?string $title = 'Kirim Pesan';

    protected static ?string $slug = 'kirim-pesan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Kirim Pesan';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Anggota';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.admin.pages.send-member-message';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'recipient_type' => 'all',
            'recipient_ids' => [],
            'subject' => '',
            'body' => '',
            'attachments' => [],
        ]);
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
                            ->directory('pesan-admin/lampiran')
                            ->visibility('public')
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

        $summary = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($data['body']))) ?? '');
        $successfulRecipients = $recipients->filter(
            fn (User $user): bool => $sentEmails->contains($user->email),
        );
        Notification::send($successfulRecipients, new AdminMemberMessageReceived(
            subject: $data['subject'],
            summary: mb_substr($summary, 0, 240),
            attachmentCount: count($attachments),
        ));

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
            ]);
        }
    }

    private static function recipientQuery(): Builder
    {
        return User::query()
            ->active()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->whereDoesntHave('roles', fn (Builder $query): Builder => $query->where('name', RoleName::Admin->value));
    }
}
