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
            'type'    => 'like',
            'message' => [
                'en' =>  trans('quote.quote_like_notification', [], 'en'),
                'ka' =>  trans('quote.quote_like_notification', [], 'ka'),
            ],
            'user'     => [
                'name'   => $this->user->name,
                'avatar' => $this->user->avatar,
            ],
            'quote_id' => $this->quote->id,
        ];
	}
}
