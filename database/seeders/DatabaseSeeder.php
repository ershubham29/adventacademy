<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SiteContentSeeder::class);

        $email = env('ADMIN_EMAIL', 'admin@adventacademy.in');

        if (! User::where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

            User::create(['name' => 'Admin', 'email' => $email, 'password' => $password]);

            $this->command?->warn("Admin login created: {$email} / {$password}  (change it under Profile after logging in)");
        }
    }
}
