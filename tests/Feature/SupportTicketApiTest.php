<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Technician;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class SupportTicketApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ticket_lifecycle_and_business_rules(): void
    {
        $client = Client::query()->create(['name' => 'Demo', 'email' => Str::uuid().'@example.test']);
        $technician = Technician::query()->create(['name' => 'Demo', 'specialization' => 'Networks']);

        $created = $this->postJson('/api/tickets', [
            'client_id' => $client->id,
            'subject' => 'Network outage',
            'description' => 'Office router is offline.',
        ])->assertCreated()->assertJsonPath('data.status', 'open');

        $id = $created->json('data.id');
        $url = "/api/tickets/{$id}";
        $created->assertHeader('Location', url($url));
        $this->getJson('/api/tickets')->assertOk()->assertJsonFragment(['id' => $id]);
        $this->getJson($url)->assertOk()->assertJsonPath('data.id', $id);
        $this->patchJson($url, ['status' => 'closed'])->assertConflict();
        $this->patchJson($url, ['status' => 'in_progress'])->assertConflict();
        $this->getJson($url)->assertJsonPath('data.status', 'open');
        $this->patchJson($url, ['technician_id' => $technician->id, 'status' => 'in_progress'])
            ->assertOk()->assertJsonPath('data.status', 'in_progress');
        $this->patchJson($url, ['technician_id' => null])->assertConflict();
        $this->putJson($url, ['subject' => 'Resolved', 'description' => 'Router replaced.', 'status' => 'closed'])
            ->assertOk()->assertJsonPath('data.status', 'closed');
        $this->patchJson($url, ['status' => 'open'])->assertConflict();
        $this->deleteJson($url)->assertNoContent();
        $this->getJson($url)->assertNotFound();
        $this->deleteJson($url)->assertNotFound();
    }

    public function test_create_checks_required_fields_and_references(): void
    {
        $this->postJson('/api/tickets', ['client_id' => 0, 'status' => 'closed'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['client_id', 'subject', 'description', 'status']);
    }
}
