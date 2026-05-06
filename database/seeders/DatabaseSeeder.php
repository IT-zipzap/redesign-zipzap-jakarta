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
        $this->call([
            CategorySeeder::class,
            CareerSeeder::class,
            LandingSettingSeeder::class,
            LandingContentSeeder::class,
            ProductSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Admin Zipzap',
            'email' => 'admin@zipzap.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }
}
