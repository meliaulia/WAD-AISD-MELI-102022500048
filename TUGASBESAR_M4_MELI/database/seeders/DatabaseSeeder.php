<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder utama: membuat akun, lalu memanggil seeder data.
     */
    public function run(): void
    {
        // Akun berpassword sederhana hanya dibuat di lingkungan pengembangan
        if (app()->environment(['local', 'testing'])) {

            // Akun admin
            $admin = User::firstOrNew(['email' => 'admin@helpdesk.com']);
            $admin->name = 'Admin Helpdesk';
            $admin->password = Hash::make('password123');
            $admin->role = 'admin';
            $admin->save();

            // Akun user
            $user = User::firstOrNew(['email' => 'user@helpdesk.com']);
            $user->name = 'User Helpdesk';
            $user->password = Hash::make('password123');
            $user->role = 'user';
            $user->save();
        }

        // Seeder data dijalankan sesuai urutan penulisan
        $this->call(KategoriMasalahSeeder::class);
    }
}