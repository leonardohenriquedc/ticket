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
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Leonardo',
            'email' => 'leodamascenodev@proton.me',
            'cpf' => '12345678956',
            'password' => 'LeonardoPHP18@'
        ]);

        $this->call(RolesAndPermissionsSeeder::class);
    }
}
