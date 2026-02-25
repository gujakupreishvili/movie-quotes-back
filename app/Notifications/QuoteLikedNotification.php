<?php

namespace App\Notifications;

use App\Models\Quote;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuoteLikedNotification extends Notification
{
	use Queueable;

	public function __construct(
		public Quote $quote,
		public User $user
	) {
	}

	public function via(object $notifiable): array
	{
		return ['database'];
	}

	public function toArray(object $notifiable): array
	{
		return [
			'type'     => 'like',
			'message'  => $this->user->name . __("quote.like_notification"),
			'user'     => [
				'name'   => $this->user->name,
				'avatar' => $this->user->avatar,
			],
			'quote_id' => $this->quote->id,
		];
	}
}
