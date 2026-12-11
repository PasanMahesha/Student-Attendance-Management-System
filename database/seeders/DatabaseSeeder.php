<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Creates the first super admin from config/sms.php (SUPER_ADMIN_* env values).
     * Safe to run more than once: an existing account is left untouched.
     */
    public function run(): void
    {
        $config = config('sms.super_admin');

        $user = User::firstOrNew(['email' => $config['email']]);

        if ($user->exists) {
            $this->command?->info("Super admin {$user->email} already exists.");

            return;
        }

        $user->fill(['name' => $config['name'], 'password' => $config['password']]);
        $user->role = Role::SuperAdmin;
        $user->save();

        $this->command?->info("Super admin {$user->email} created.");
    }
}
