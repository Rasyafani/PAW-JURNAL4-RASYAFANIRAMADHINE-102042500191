<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'siti@celoe.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
            
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // TODO 8: Tambahkan minimal 2 mata kuliah lagi dengan semester berbeda, 1 mahasiswa tambahan, 2 tugas, dan contoh data submission

        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF204'],
            [
                'nama_mk' => 'Basis Data Relasional',
                'deskripsi' => 'Mempelajari konsep basis data relasional.',
                'sks' => 3,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );
        
        // Mata kuliah tambahan 2
        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF402'],
            [
                'nama_mk' => 'Arsitektur Layanan Awan',
                'deskripsi' => 'Mempelajari arsitektur dan layanan cloud computing.',
                'sks' => 3,
                'semester' => 'Genap 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // Tugas pertama
        $tugas1 = Assignment::firstOrCreate(
            [
                'course_id' => $course1->id,
                'judul' => 'Tugas 1: Implementasi Middleware & Eloquent ORM',
            ],
            [
                'deskripsi' => 'Jelaskan cara kerja Route Middleware dan implementasi relasi Eloquent pada Laravel.',
                'deadline' => now()->addDays(5),
            ]
        );

        // Tugas kedua
        $tugas2 = Assignment::firstOrCreate(
            [
                'course_id' => $course1->id,
                'judul' => 'Tugas 2: Pengelolaan Database Laravel',
            ],
            [
                'deskripsi' => 'Jelaskan penggunaan migration, seeder, dan Eloquent ORM dalam Laravel.',
                'deadline' => now()->addDays(7),
            ]
        );
        // Contoh pengumpulan tugas mahasiswa
        Submission::updateOrCreate(
            [
                'assignment_id' => $tugas1->id,
                'user_id' => $mahasiswa1->id,
            ],
            [
                'jawaban' => 'Middleware digunakan untuk membatasi akses pengguna berdasarkan role. Eloquent ORM digunakan untuk mengelola relasi database.',
                'submitted_at' => now(),
                'nilai' => 80,
                'catatan_dosen' => 'Penjelasan sangat terstruktur!',
            ]
        );

        Submission::updateOrCreate(
            [
                'assignment_id' => $tugas1->id,
                'user_id' => $mahasiswa2->id,
            ],
            [
                'jawaban' => 'Eloquent ORM mempermudah interaksi dengan database menggunakan model Laravel.',
                'submitted_at' => now(),
                'nilai' => 90,
                'catatan_dosen' => 'Jawaban sudah baik dan lengkap.',
            ]
        );
    }
}
