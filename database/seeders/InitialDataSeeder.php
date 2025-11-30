<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User (jika belum ada)
        User::firstOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Create Teacher User (jika belum ada)
        User::firstOrCreate(
            ['email' => 'guru@sekolah.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'is_active' => true,
            ]
        );

        // Create Academic Year (jika belum ada)
        if (DB::table('academic_years')->count() == 0) {
            DB::table('academic_years')->insert([
                [
                    'tahun_ajaran' => '2024/2025',
                    'semester' => 'ganjil',
                    'tanggal_mulai' => '2024-07-15',
                    'tanggal_selesai' => '2024-12-20',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tahun_ajaran' => '2024/2025',
                    'semester' => 'genap',
                    'tanggal_mulai' => '2025-01-06',
                    'tanggal_selesai' => '2025-06-20',
                    'is_active' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }
    }
}