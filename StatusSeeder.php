<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['Active', 'Inactive', 'Graduated', 'Suspended', 'On Leave'];

        foreach ($statuses as $status) {
            Status::create(['name' => $status]);
        }

        $this->command->info('Statuses seeded!');
    }
}
