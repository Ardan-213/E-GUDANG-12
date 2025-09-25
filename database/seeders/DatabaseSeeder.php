<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama'      => 'Ardan Web',
            'email'     => 'superadmin@gmail.com',
            'jabatan'   => 'SuperAdmin',
            'password'  => Hash::make('123123123'),
        ]);

        User::create([
            'nama'      => 'Duta',
            'email'     => 'admin@gmail.com',
            'jabatan'   => 'Admin',
            'password'  => Hash::make('123123123'),
        ]);

        User::create([
            'nama'      => 'Duta Ardan',
            'email'     => 'karyawan@gmail.com',
            'jabatan'   => 'karyawan',
            'password'  => Hash::make('123123123'),
        ]);
    }
}
