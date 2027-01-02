<?php

namespace App\Notifications;

use App\Models\MembershipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MembershipApplicationConfirmation extends Notification
{
    use Queueable;

    public function __construct(
        private readonly MembershipApplication $application,
        private readonly string $adminName,
        private readonly string $adminEmail,
        private readonly string $adminPhone,
    ) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $application = $this->application;

        return (new MailMessage)
            ->subject('Konfirmasi penerimaan form pendaftaran Pramuka USU')
            ->view('emails.membership-application-confirmation', [
                'application' => $application,
                'adminName' => $this->adminName,
                'adminEmail' => $this->adminEmail,
                'adminPhone' => $this->adminPhone,
            ]);
    }
}
