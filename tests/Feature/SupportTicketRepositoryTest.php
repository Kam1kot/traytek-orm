<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Client;
use App\Models\Technician;
use App\Repositories\SupportTicketRepository;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class SupportTicketRepositoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_it_manages_support_tickets_in_mysql(): void
    {
        $repository = $this->app->make(SupportTicketRepository::class);
        $client = Client::query()->create([
            'name' => 'Demo client',
            'email' => Str::uuid().'@example.test',
        ]);
        $technician = Technician::query()->create([
            'name' => 'Demo technician',
            'specialization' => 'Network support',
        ]);

        $ticket = $repository->create([
            'client_id' => $client->id,
            'subject' => 'Network outage',
            'description' => 'The office router is offline.',
        ]);

        $this->assertSame(TicketStatus::Open, $ticket->status);
        $this->assertNull($ticket->technician_id);
        $this->assertTrue($repository->find($ticket->id)->client->is($client));
        $this->assertTrue($repository->all()->contains($ticket));

        $updated = $repository->update($ticket->id, [
            'technician_id' => $technician->id,
            'status' => TicketStatus::InProgress,
        ]);

        $this->assertTrue($updated->technician->is($technician));
        $this->assertDatabaseHas('support_tickets', [
            'id' => $ticket->id,
            'technician_id' => $technician->id,
            'status' => 'in_progress',
        ]);

        $technician->delete();
        $this->assertNull($repository->find($ticket->id)->technician_id);
        $this->assertTrue($repository->delete($ticket->id));
        $this->assertNull($repository->find($ticket->id));
        $this->assertFalse($repository->delete($ticket->id));
    }
}
