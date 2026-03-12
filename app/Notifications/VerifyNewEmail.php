<?php
namespace App\Notifications;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyNewEmail extends Notification
{
    public function __construct(public string $token, protected ?string $userLocale = null) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = url('email.change.verify', [
            'token'  => $this->token,
            'locale' => $this->userLocale ?? 'en',
        ]);

        return (new MailMessage)
            ->subject('Verify your new email')
            ->view('emails.verify-email', [
                'url'  => $url,
                'user' => $notifiable,
                'locale' => $this->userLocale ?? 'en', 
            ]);
    }
}