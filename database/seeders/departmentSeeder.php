<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class departmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('departments')->insert([
            [
                'slug' => 'billing',
                'name' => 'Billing & Payments',
                'keywords' => json_encode(['bill', 'payment', 'refund', 'invoice']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'technical',
                'name' => 'Technical Support',
                'keywords' => json_encode(['bug', 'error', 'broken', 'issue']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'sales',
                'name' => 'Sales',
                'keywords' => json_encode(['price', 'demo', 'buy', 'purchase']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'general',
                'name' => 'Customer Service',
                'keywords' => json_encode(['help', 'question', 'support']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
