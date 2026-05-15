<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Reza S',
            'employee_id' => 'KSR001',  // Ganti email dengan NIK
            'email' => 'reza@alfamart.com',  // Email tetap ada tapi optional
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Admin',
            'employee_id' => 'ADM001',  // Ganti email dengan NIK
            'email' => 'admin@alfamart.com',  // Email tetap ada tapi optional
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
    }
}
