<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\SupportTicket;
use App\Repositories\SupportTicketRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SupportTicketService
{
    public function __construct(private SupportTicketRepository $tickets) {}

    /** @return Collection<int, SupportTicket> */
    public function all(): Collection
    {
        return $this->tickets->all();
    }

    public function find(int $id): SupportTicket
    {
        return $this->tickets->find($id) ?? throw new NotFoundHttpException('Заявка не найдена.');
    }

    public function create(array $attributes): SupportTicket
    {
        $attributes['status'] = TicketStatus::Open;

        return $this->tickets->create($attributes);
    }

    public function update(int $id, array $attributes): SupportTicket
    {
        return DB::transaction(function () use ($id, $attributes) {
            $ticket = $this->tickets->findForUpdate($id)
                ?? throw new NotFoundHttpException('Заявка не найдена.');
            $next = isset($attributes['status']) ? TicketStatus::from($attributes['status']) : $ticket->status;
            $technician = array_key_exists('technician_id', $attributes)
                ? $attributes['technician_id']
                : $ticket->technician_id;

            $allowed = match ($ticket->status) {
                TicketStatus::Open => [TicketStatus::Open, TicketStatus::InProgress],
                TicketStatus::InProgress => [TicketStatus::InProgress, TicketStatus::Closed],
                TicketStatus::Closed => [TicketStatus::Closed],
            };

            if (! in_array($next, $allowed, true)) {
                throw new ConflictHttpException('Допустимые переходы: open → in_progress → closed.');
            }

            if ($next === TicketStatus::InProgress && $technician === null) {
                throw new ConflictHttpException('Перед переводом в работу назначьте специалиста.');
            }

            return $this->tickets->update($id, $attributes);
        });
    }

    public function delete(int $id): void
    {
        if (! $this->tickets->delete($id)) {
            throw new NotFoundHttpException('Заявка не найдена.');
        }
    }
}
