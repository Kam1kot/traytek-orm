<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function rules(): array
    {
        $presence = $this->isMethod('PUT') ? 'required' : 'sometimes';

        return [
            'client_id' => ['missing'],
            'technician_id' => ['sometimes', 'nullable', 'integer', 'exists:technicians,id'],
            'subject' => [$presence, 'required', 'string', 'max:255'],
            'description' => [$presence, 'required', 'string', 'max:10000'],
            'status' => ['sometimes', 'required', Rule::enum(TicketStatus::class)],
        ];
    }
}
