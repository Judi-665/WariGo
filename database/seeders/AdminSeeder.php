<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => 'Admin Wari',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'CHANGE_ME_BEFORE_USE')),
                'is_admin' => true,
                'trial_ends_at' => now()->addYears(10), 
            ]
        );

        $this->command->info('Compte admin créé/mis à jour : ' . env('ADMIN_EMAIL', 'admin@example.com'));
    }
}