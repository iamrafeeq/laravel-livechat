<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'status'          => $this->status,
            'department_id'   => $this->department_id,
            'last_message_at' => $this->last_message_at,
            'department'      => $this->whenLoaded('department'),
            'assigned_agent'  => $this->whenLoaded('assignedAgent'),
        ];
    }
}
