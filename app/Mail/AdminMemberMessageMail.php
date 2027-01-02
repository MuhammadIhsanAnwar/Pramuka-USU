<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;
use Illuminate\Mail\Mailable;

class AdminMemberMessageMail extends Mailable
{
    use Queueable;

    /**
     * @param array<int, array{path: string, name: string}> $attachments
     */
    public function __construct(
        public readonly string $subjectLine,
        public readonly string $bodyHtml,
        public readonly array $uploadedAttachments = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
            replyTo: [new Address(
                (string) config('mail.reply_to.address'),
                (string) config('mail.reply_to.name'),
            )],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-member-message',
            with: ['bodyHtml' => new HtmlString($this->bodyHtml)],
        );
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        return array_map(static function (array $file): Attachment {
            $disk = Storage::disk('public_storage');

            return Attachment::fromStorageDisk('public_storage', $file['path'])
                ->as($file['name'])
                ->withMime($disk->mimeType($file['path']) ?: 'application/octet-stream');
        }, $this->uploadedAttachments);
    }
}
