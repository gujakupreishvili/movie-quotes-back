<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuoteCommented implements ShouldBroadcast
{
	use Dispatchable, InteractsWithSockets, SerializesModels;

	public function __construct(
		public int $userId,
		public array $data
	) {
	}

	public function broadcastOn(): PrivateChannel
	{
		return new PrivateChannel('notifications.' . $this->userId);
	}

	public function broadcastAs(): string
	{
		return 'quote.commented';
	}
}
