<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
	use Queueable;

	public string $token;

	protected ?string $userLocale;

	public function __construct(string $token, ?string $locale = null)
	{
		$this->token = $token;
		$this->userLocale = $locale;
	}

	public function via(object $notifiable): array
	{
		return ['mail'];
	}

	public function toMail(object $notifiable): MailMessage
	{
		$localePrefix = $this->userLocale === 'ka' ? '/ka' : '';

		$resetUrl = (config('app.frontend_url'))
		 . $localePrefix
		 . '?modal=reset&token='
		 . $this->token
		 . '&email=' . urlencode($notifiable->email);

		return (new MailMessage)
			->subject('Reset Your Password')
			->view('emails.reset-password', [
				'url'   => $resetUrl,
				'user'  => $notifiable,
				'token' => $this->token,
                'locale' => $this->userLocale ?? 'en',
			]);
	}
}
