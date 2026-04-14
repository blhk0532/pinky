<?php

declare(strict_types=1);

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

    class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'b',
            'email' => 'b@b.b',
            'password' => bcrypt('a'),
            'email_verified_at' => now(),
        ]);
    }
}


