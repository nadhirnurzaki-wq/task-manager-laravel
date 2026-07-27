<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Membaca Materi Pengantar Sistem Informasi',
            'description' => 'Mempelajari konsep dasar sistem informasi, komponen sistem informasi, dan peran sistem informasi dalam organisasi.',
            'priority' => 'low',
            'status' => 'completed',
            'due_date' => '2026-07-28',
        ]);

        Task::create([
            'title' => 'Membuat Rangkuman Sistem Informasi Manajemen',
            'description' => 'Membuat rangkuman mengenai pengertian, tujuan, fungsi, dan manfaat Sistem Informasi Manajemen.',
            'priority' => 'medium',
            'status' => 'pending',
            'due_date' => '2026-07-30',
        ]);

        Task::create([
            'title' => 'Menganalisis Sistem Informasi dan Teknologi Informasi',
            'description' => 'Menganalisis perbedaan antara Sistem Informasi dan Teknologi Informasi serta memberikan contoh penerapannya.',
            'priority' => 'medium',
            'status' => 'pending',
            'due_date' => '2026-08-02',
        ]);

        Task::create([
            'title' => 'Membuat ERD Sistem Informasi Akademik',
            'description' => 'Merancang Entity Relationship Diagram untuk sistem informasi akademik yang mencakup Mahasiswa, Dosen, Mata Kuliah, Kelas, dan KRS.',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => '2026-08-05',
        ]);

        Task::create([
            'title' => 'Membuat Use Case Diagram Sistem Informasi Perpustakaan',
            'description' => 'Membuat Use Case Diagram yang menggambarkan interaksi antara pengguna, anggota, petugas, dan sistem informasi perpustakaan.',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => '2026-08-08',
        ]);

        Task::create([
            'title' => 'Merancang Database Sistem Informasi Penjualan',
            'description' => 'Membuat rancangan database untuk sistem informasi penjualan yang mencakup pengguna, produk, pelanggan, transaksi, dan detail transaksi.',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => '2026-08-12',
        ]);

        Task::create([
            'title' => 'Membuat Prototype Sistem Informasi Akademik',
            'description' => 'Membuat prototype antarmuka sistem informasi akademik yang mencakup halaman login, dashboard, data mahasiswa, dan data mata kuliah.',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => '2026-08-15',
        ]);

        Task::create([
            'title' => 'Analisis Kebutuhan Sistem Informasi Rumah Sakit',
            'description' => 'Menganalisis kebutuhan pengguna dan sistem untuk membangun Sistem Informasi Rumah Sakit, termasuk pasien, dokter, jadwal, rekam medis, dan pembayaran.',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => '2026-08-20',
        ]);
    }
}