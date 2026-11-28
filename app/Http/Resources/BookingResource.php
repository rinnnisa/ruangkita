<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => $this->whenLoaded('user', fn () => $this->user->name),
            'room' => $this->whenLoaded('room', fn () => $this->room->name),
            'booking_date' => $this->booking_date?->format('Y-m-d'),
            'start_time' => substr((string) $this->start_time, 0, 5),
            'end_time' => substr((string) $this->end_time, 0, 5),
            'purpose' => $this->purpose,
            'status' => $this->status,
        ];
    }
}
