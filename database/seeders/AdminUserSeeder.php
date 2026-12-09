<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates (or updates) the first admin from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     * Nothing is hard-coded here. If the variables are missing, nothing is created.
     */
    public function run(): void
    {
        $email = config('indiehub.admin_email');
        $password = config('indiehub.admin_password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD are not set in .env - no admin created.');

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = $admin->name ?: 'Administrator';
        $admin->password = $password;            // hashed automatically by the model cast
        $admin->role = User::ROLE_ADMIN;         // set explicitly: role is not mass-assignable
        $admin->email_verified_at = now();
        $admin->save();

        $this->command?->info("Admin account ready: {$email}");
    }
}
