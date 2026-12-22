<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'mahasiswa']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@vark.test'],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD')]
        );

        $admin->assignRole('admin');
    }
}