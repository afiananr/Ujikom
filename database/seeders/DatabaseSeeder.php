<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. SEED DATA USER (Untuk Login) ---
        
        // Admin
        User::create([
            'name' => 'Administrator',
            'id_pegawai' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'), // Password sesuai request kamu: admin
            'role' => 'admin',
        ]);

        // Eksekutif
        User::create([
            'name' => 'Direktur Utama',
            'id_pegawai' => 'eksekutif',
            'email' => 'eksekutif@mail.com',
            'password' => Hash::make('eksekutif'),
            'role' => 'eksekutif',
        ]);

        // Pegawai (User untuk login budi)
        User::create([
            'name' => 'Budi Santoso',
            'id_pegawai' => 'P001',
            'email' => 'budi@mail.com',
            'password' => Hash::make('newpegawai'),
            'role' => 'pegawai',
        ]);

        \App\Models\Employee::create([
            'id_pegawai' => 'P001',
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'pendidikan' => 'S1',
            'tanggal_lahir' => '1995-05-10'
        ]);


        // --- 2. SEED DATA PEGAWAI (Untuk Dashboard & Grafik) ---
        
        $dataPegawai = [
            ['id_pegawai' => 'P002', 'nama' => 'Siti Aminah', 'jenis_kelamin' => 'Perempuan', 'pendidikan' => 'S1', 'tanggal_lahir' => '1998-12-20'],
            ['id_pegawai' => 'P003', 'nama' => 'Agus Setiawan', 'jenis_kelamin' => 'Laki-laki', 'pendidikan' => 'D3', 'tanggal_lahir' => '1990-03-15'],
            ['id_pegawai' => 'P004', 'nama' => 'Dewi Lestari', 'jenis_kelamin' => 'Perempuan', 'pendidikan' => 'S2', 'tanggal_lahir' => '1985-07-25'],
            ['id_pegawai' => 'P005', 'nama' => 'Eko Prasetyo', 'jenis_kelamin' => 'Laki-laki', 'pendidikan' => 'SMA', 'tanggal_lahir' => '2004-01-05'],
            ['id_pegawai' => 'P006', 'nama' => 'Rina Permata', 'jenis_kelamin' => 'Perempuan', 'pendidikan' => 'S1', 'tanggal_lahir' => '1992-11-30'],
            ['id_pegawai' => 'P007', 'nama' => 'Andi Wijaya', 'jenis_kelamin' => 'Laki-laki', 'pendidikan' => 'D3', 'tanggal_lahir' => '1997-09-12'],
            ['id_pegawai' => 'P008', 'nama' => 'Maya Sari', 'jenis_kelamin' => 'Perempuan', 'pendidikan' => 'S1', 'tanggal_lahir' => '2000-05-15'],
        ];

        foreach ($dataPegawai as $p) {
            Employee::create($p);
            // Optionally create user accounts for them so they can all log in
            User::create([
                'name' => $p['nama'],
                'id_pegawai' => $p['id_pegawai'],
                'email' => strtolower(str_replace(' ', '', $p['nama'])) . '@mail.com',
                'password' => Hash::make('newpegawai'),
                'role' => 'pegawai',
            ]);
        }
    }
}