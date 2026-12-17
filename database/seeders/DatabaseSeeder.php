<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Pemilik Toko', 'owner01', 'pemilik', 'owner123'],
            ['Kasir', 'kasir01', 'kasir', 'kasir123'],
            ['Admin Gudang', 'gudang01', 'admin_gudang', 'gudang123'],
        ];

        foreach ($akun as [$name, $username, $role, $password]) {
            User::create([
                'name' => $name,
                'username' => $username,
                'role' => $role,
                'password' => $password, // otomatis di-hash oleh model User
            ]);
        }
    }
}