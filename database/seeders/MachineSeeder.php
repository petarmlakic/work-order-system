<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('machines')->insert([
            [
                'name' => 'CNC Machine 1',
                'location' => 'Production Hall A',
                'type' => 'CNC',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KUKA Robot 1',
                'location' => 'Production Hall B',
                'type' => 'Industrial Robot',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Assembly Line 1',
                'location' => 'Production Hall C',
                'type' => 'Assembly Line',
                'status' => 'Maintenance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
