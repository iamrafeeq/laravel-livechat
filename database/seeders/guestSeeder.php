<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Guest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
class guestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('guests')->insert([
    [
        'guest_id'   => 'guest_' . Str::uuid(),
        'name'       => null,
        'email'      => null,
        'metadata'   => json_encode([
            'ip'         => '192.168.1.1',
            'user_agent' => 'Mozilla/5.0 Chrome/120',
        ]),
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'guest_id'   => 'guest_' . Str::uuid(),
        'name'       => null,
        'email'      => null,
        'metadata'   => json_encode([
            'ip'         => '192.168.1.2',
            'user_agent' => 'Mozilla/5.0 Firefox/120',
        ]),
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);



}
}
