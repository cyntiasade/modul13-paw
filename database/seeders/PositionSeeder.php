<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'code' => 'MGR',
                'name' => 'Manager',
                'description' => 'Manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'SPV',
                'name' => 'Supervisor',
                'description' => 'Supervisor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'STF',
                'name' => 'Staff',
                'description' => 'Staff',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
