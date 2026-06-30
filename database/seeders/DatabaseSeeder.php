<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Admin
        User::create([
            'name'     => 'Admin Sistem',
            'email'    => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Dosen
        User::create([
            'name'     => 'Dr. Budi Santoso',
            'email'    => 'dosen@kampus.ac.id',
            'password' => Hash::make('password'),
            'role'     => 'dosen',
        ]);

        // Mahasiswa
        User::create([
            'name'     => 'Akmal Maulana',
            'email'    => 'mahasiswa@kampus.ac.id',
            'password' => Hash::make('password'),
            'role'     => 'mahasiswa',
        ]);
    }
}