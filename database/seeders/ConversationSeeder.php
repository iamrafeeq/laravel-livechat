<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $guestIds = DB::table('guests')->pluck('guest_id');
        $departmentId = DB::table('departments')->value('id');

        DB::table('conversations')->insert([
            [
                'guest_id'          => $guestIds[0],
                'department_id'     => $departmentId,
                'assigned_agent_id' => null,
                'status'            => 'open',
                'last_message_at'   => null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'guest_id'          => $guestIds[1] ?? $guestIds[0],
                'department_id'     => $departmentId,
                'assigned_agent_id' => null,
                'status'            => 'open',
                'last_message_at'   => null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}
