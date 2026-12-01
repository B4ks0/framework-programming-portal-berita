<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Membuat role "admin" dan satu akun admin.
     */
    public function run(): void
    {
        // 1. Buat role admin (jika belum ada)
        $role = Role::firstOrCreate(['name' => 'admin']);

        // 2. Buat akun admin (jika belum ada)
        $admin = User::firstOrCreate(
            ['email' => 'admin@blog.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Berikan role admin ke akun tersebut
        $admin->assignRole($role);

        // 4. Akun biasa TANPA role admin (untuk menguji bahwa login ditolak)
        User::firstOrCreate(
            ['email' => 'user@blog.test'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password'),
            ]
        );
    }
}
