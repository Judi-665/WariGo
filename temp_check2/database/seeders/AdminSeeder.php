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
            ['email' => 'admin@wari.com'],
            [
                'name' => 'Admin Wari',
                'password' => Hash::make('Judicael6658@#'),
                'is_admin' => true,
                'trial_ends_at' => now()->addYears(10), // pour ne jamais bloquer ce compte
            ]
        );

        $this->command->info('Compte admin créé : admin@wari.com / Judicael6658@#');
    }
}