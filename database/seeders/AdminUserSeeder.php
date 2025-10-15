<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@pmmsite.id',
            'email_verified_at' => now(),
            'password' => Hash::make('12341234'),
            'location_id' => 1,
            'role_id' => 1,
            'approve' => 1,
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => null,
            'deleted_at' => null,
        ]);
    }
}