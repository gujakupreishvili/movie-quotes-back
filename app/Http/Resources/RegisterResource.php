<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegisterResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'         => $this->id,
			'name'       => $this->name,
			'email'      => $this->email,
			'avatar'     => asset('storage/' . $this->avatar),
			'created_at' => $this->created_at,
		];
	}
}
