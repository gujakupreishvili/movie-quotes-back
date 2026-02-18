<?php

namespace App\Notifications;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends Notification
{
	use Queueable;

	protected ?string $userLocale;

	public function __construct(?string $locale = null)
	{
		$this->userLocale = $locale;
	}

	public function via(object $notifiable): array
	{
		return ['mail'];
	}

	public function toMail(User $notifiable): MailMessage
	{
		$verificationUrl = $this->verificationUrl($notifiable);
		return (new MailMessage)
			->subject('Verify Email Address')
			->view('emails.verify-email', [
				'url'  => $verificationUrl,
				'user' => $notifiable,
			]);
	}

	protected function verificationUrl(User $notifiable): string
	{
		return URL::temporarySignedRoute(
			'verification.verify',
			Carbon::now()->addMinutes(60),
			[
				'id'     => $notifiable->getKey(),
				'hash'   => sha1($notifiable->getEmailForVerification()),
				'locale' => $this->userLocale ?? 'en',
			]
		);
	}
}
