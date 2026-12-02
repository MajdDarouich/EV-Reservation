<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportTicketResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'description' => $this->description,
            'status' => $this->status,
            'station' => $this->whenLoaded('station', fn () => $this->station ? [
                'name' => $this->station->name,
            ] : null),
            'charger' => $this->whenLoaded('charger', fn () => $this->charger ? [
                'model' => $this->charger->model,
                'serial_number' => $this->charger->serial_number,
            ] : null),
            'charging_session_id' => $this->charging_session_id,
            'assigned_staff' => $this->whenLoaded('assignedStaff', fn () => $this->assignedStaff?->full_name),
            'replies' => SupportTicketReplyResource::collection($this->whenLoaded('replies')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
