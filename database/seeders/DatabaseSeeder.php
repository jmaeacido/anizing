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
        User::updateOrCreate(['email' => 'owner@anizing.local'], [
            'name' => 'Anizing Owner',
            'password' => 'change-me-now-123',
            'is_admin' => true,
        ]);
        $this->call(DemoLibrarySeeder::class);
    }
}
