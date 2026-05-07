<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\guestSeeder;
use Database\Seeders\messageSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            guestSeeder::class,
            departmentSeeder::class,
            AdminSeeder::class,
            ConversationSeeder::class,
            messageSeeder::class,
        ]);


    }
}
