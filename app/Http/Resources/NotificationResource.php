<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
        'id'         => $this->id,
        'type'       => $this->data['type'],
        'message'    => $this->data['message'],
        'user'       => $this->data['user'],
        'quote_id'   => $this->data['quote_id'],
        'read_at'    => $this->read_at,
        'created_at' => $this->created_at,
    ];
    }
}