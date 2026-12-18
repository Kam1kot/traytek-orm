<?php

namespace App\Repositories;

use App\Models\SupportTicket;

class SupportTicketRepository
{
    public function create(array $attributes)
    {
        return SupportTicket::query()->create($attributes)->refresh();
    }

    public function all()
    {
        return SupportTicket::query()
            ->with(['client', 'technician'])
            ->orderBy('id')
            ->get();
    }

    public function find(int $id)
    {
        return SupportTicket::query()->with(['client', 'technician'])->find($id);
    }

    public function findForUpdate(int $id): ?SupportTicket
    {
        return SupportTicket::query()->lockForUpdate()->find($id);
    }

    public function update(int $id, array $attributes)
    {
        $ticket = SupportTicket::query()->findOrFail($id);
        $ticket->update($attributes);

        return $ticket->refresh();
    }

    public function delete(int $id)
    {
        return SupportTicket::query()->whereKey($id)->delete() === 1;
    }
}
