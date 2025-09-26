<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sites')->insert([
            [
                'name' => 'Head Office Cilegon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jeruk Legi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cilacap',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Narogong',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tuban',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
