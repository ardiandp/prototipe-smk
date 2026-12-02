<?php

namespace Database\Seeders;

use App\Models\Guardian;
use Illuminate\Database\Seeder;

class GuardianSeeder extends Seeder
{
    /**
     * Seed deterministic fictional guardians.
     */
    public function run(): void
    {
        Guardian::query()->withTrashed()->forceDelete();

        Guardian::factory()
            ->count(12)
            ->sequence(fn ($sequence) => [
                'full_name' => 'Wali Demo '.($sequence->index + 1),
                'email' => 'wali'.($sequence->index + 1).'@example.test',
                'status' => 'active',
            ])
            ->create();
    }
}