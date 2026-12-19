<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Technician;
use Illuminate\Database\Seeder;

class SupportTicketDemoSeeder extends Seeder
{
    public function run(): void
    {
        $client = Client::query()->firstOrCreate(
            ['email' => 'lab5-client@example.test'],
            ['name' => 'Учебный клиент'],
        );
        $technician = Technician::query()->firstOrCreate([
            'name' => 'Учебный специалист',
            'specialization' => 'Сетевая поддержка',
        ]);

        $this->command->info("client_id={$client->id}; technician_id={$technician->id}");
    }
}
