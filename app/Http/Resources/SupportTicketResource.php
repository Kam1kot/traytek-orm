<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'technician_id' => $this->technician_id,
            'subject' => $this->subject,
            'description' => $this->description,
            'status' => $this->status->value,
        ];
    }
}
