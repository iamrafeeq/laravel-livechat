<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use illuminate\Support\Facades\DB;

class messageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('messages')->insert([
            [
                'conversation_id' => 1,
                'sender_type' => 'guest',
                'sender_id' => 'guest_12345',
                'body' => 'Hello, I need help with my order.',
                'attachments' => null,
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'conversation_id' => 1,
                'sender_type' => 'agent',
                'sender_id' => '1',
                'body' => 'Hi! I am here to assist you.',
                'attachments' => null,
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
