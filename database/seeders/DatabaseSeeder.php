<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $email = 'admin@sophia-store.com';
        $username = 'abiva';

        $user = User::query()
            ->where('email', $email)
            ->orWhere('username', $username)
            ->first();

        if (!$user) {
            $user = new User();
        }

        $user->fill([
            'email' => $email,
            'name' => 'Sophia Store',
            'username' => $username,
            'password' => Hash::make('SOPHIASTORE@2026'),
        ]);
        $user->save();
    }
}
