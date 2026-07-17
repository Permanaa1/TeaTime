<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the Owner
        User::firstOrCreate(
            ['email' => 'owner@teatime.com'],
            [
                'name' => 'Owner',
                'password' => Hash::make('123456'),
                'role' => 'owner',
            ]
        );
    }
}
