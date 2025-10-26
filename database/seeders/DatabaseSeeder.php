<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed application data
        $this->call([
            \Database\Seeders\PolicySeeder::class,
            \Database\Seeders\ClaimSeeder::class,
            \Database\Seeders\ContactMessageSeeder::class,
        ]);
    }
}
