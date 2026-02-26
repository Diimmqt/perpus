<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use App\Models\DailyReport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Demo account
        User::create([
            'name' => 'Demo User',
            'email' => 'demo@perpustakaan.com',
            'password' => Hash::make('demo123'),
            'email_verified_at' => now(),
        ]);

        // Daftar judul buku populer Indonesia
        $judulBuku = [
            'Laskar Pelangi', 'Bumi Manusia', 'Pulang', 'Filosofi Teras', 'Cantik Itu Luka',
            'Saman', 'Negeri 5 Menara', 'Laut Bercerita', 'Perahu Kertas', 'Surat Kecil untuk Tuhan',
            'Negeri Para Bedebah', 'Cantik Itu Luka', 'Ronggeng Dukuh Paruk', 'Prahara Cinta di Kota Hujan', 'Ayat-Ayat Cinta',
            'Negeri di Ujung Tanduk', 'Cahaya Di Atas Sajadah', 'Perempuan Berkalung Sorban', 'Matahari', 'Bulan',
            'Bintang', 'Matahari Minor', 'Ceros dan Batarizona', 'Komet', 'Asteroid',
            'Galaksi', 'Nebula', 'Supernova', 'Bidadari-Bidadari Surga', 'Ketika Cinta Bertasbih',
            'Dalam Mihrab Cinta', 'Cinta Suci Zahrana', 'Cinta di Ujung Sajadah', 'Pudarnya Pesona Cleopatra', 'Mata Najwa',
            'Api Tauhid', 'Diantara Salat dan Cinta', 'Ketika Mas Gagah Pergi', 'Jingga dan Senja', 'Senja dan Cinta yang Sederhana',
            'Hujan', 'Laut dan Cerita yang Tidak Selesai', 'Kucing Terakhir', 'Kambing Jantan', 'Marmut Merah Jambu',
            'Raditya Dika', 'Cinta Brontosaurus', 'Marmut Merah Jambu', 'Kambing Jantan', 'Babi Hidup'
        ];

        $penulis = [
            'Andrea Hirata', 'Pramoedya Ananta Toer', 'Tere Liye', 'Henry Manampiring', 'Eka Kurniawan',
            'Ayu Utami', 'Ahmad Fuadi', 'Leila S. Chudori', 'Dee Lestari', 'Agnes Davonar',
            'Tere Liye', 'Eka Kurniawan', 'Ahmad Tohari', 'Asma Nadia', 'Habiburrahman El Shirazy',
            'Tere Liye', 'Habiburrahman El Shirazy', 'Abidah El Khalieqy', 'Tere Liye', 'Tere Liye',
            'Tere Liye', 'Tere Liye', 'Dee Lestari', 'Dee Lestari', 'Dee Lestari',
            'Dee Lestari', 'Dee Lestari', 'Dee Lestari', 'Asma Nadia', 'Habiburrahman El Shirazy',
            'Habiburrahman El Shirazy', 'Habiburrahman El Shirazy', 'Asma Nadia', 'Asma Nadia', 'Asma Nadia',
            'Habiburrahman El Shirazy', 'Habiburrahman El Shirazy', 'Raditya Dika', 'Ziggy Zezsyazeoviennazabzhilk', 'Ziggy Zezsyazeoviennazabzhilk',
            'Tere Liye', 'Leila S. Chudori', 'Mochtar Lubis', 'Raditya Dika', 'Raditya Dika',
            'Raditya Dika', 'Raditya Dika', 'Raditya Dika', 'Raditya Dika', 'Raditya Dika'
        ];

        // Create 50 buku
        $bukus = [];
        for ($i = 0; $i < 50; $i++) {
            $bukus[] = Buku::create([
                'judul' => $judulBuku[$i] . ($i >= 45 ? ' ' . ($i - 44) : ''),
                'penulis' => $penulis[$i],
                'tahun' => rand(2000, 2024),
                'stok' => rand(1, 15),
            ]);
        }

        // Daftar nama peminjam
        $namaDepan = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gunawan', 'Hana', 'Indra', 'Joko',
                      'Kartika', 'Lukman', 'Maya', 'Nadia', 'Oscar', 'Putri', 'Qori', 'Rina', 'Sari', 'Toni',
                      'Umi', 'Vina', 'Wawan', 'Xena', 'Yudi', 'Zahra', 'Andi', 'Bella', 'Chandra', 'Dian',
                      'Eka', 'Fajar', 'Gita', 'Hadi', 'Irma', 'Jihan', 'Kevin', 'Linda', 'Mira', 'Nana'];

        $namaBelakang = ['Pratama', 'Sari', 'Wijaya', 'Kusuma', 'Hidayat', 'Permata', 'Saputra', 'Lestari', 'Nugraha', 'Putra',
                        'Dewi', 'Santoso', 'Hartono', 'Susanto', 'Wibowo', 'Setiawan', 'Haryanto', 'Gunawan', 'Suryadi', 'Prasetyo'];

        $kelas = ['X-A', 'X-B', 'X-C', 'XI-A', 'XI-B', 'XI-C', 'XII-A', 'XII-B', 'XII-C', 'XII-IPA', 'XII-IPS'];

        // Create 40 peminjam
        $peminjams = [];
        for ($i = 0; $i < 40; $i++) {
            $peminjams[] = Peminjam::create([
                'nama' => $namaDepan[$i] . ' ' . $namaBelakang[array_rand($namaBelakang)],
                'kelas' => $kelas[array_rand($kelas)],
                'alamat' => 'Jl. ' . ['Merdeka', 'Sudirman', 'Gatot Subroto', 'Ahmad Yani', 'Diponegoro'][rand(0, 4)] . ' No. ' . rand(1, 100),
                'no_hp' => '08' . rand(1000000000, 9999999999),
            ]);
        }

        // Create peminjaman
        $statuses = ['dipinjam', 'kembali'];
        for ($i = 0; $i < 60; $i++) {
            $status = $statuses[rand(0, 1)];
            $tanggalPinjam = now()->subDays(rand(1, 30))->format('Y-m-d');
            
            Peminjaman::create([
                'peminjam_id' => $peminjams[rand(0, 39)]->id,
                'buku_id' => $bukus[rand(0, 49)]->id,
                'tanggal_pinjam' => $tanggalPinjam,
                'status' => $status,
                'tanggal_kembali' => $status === 'kembali' ? now()->subDays(rand(0, 5))->format('Y-m-d') : null,
            ]);
        }

        // Create daily reports for last 30 days
        for ($i = 30; $i >= 1; $i--) {
            DailyReport::create([
                'tanggal' => now()->subDays($i)->format('Y-m-d'),
                'total_pengunjung' => rand(20, 100),
                'total_peminjaman' => rand(5, 30),
                'catatan' => ['Hari ramai', 'Cukup sepi', 'Normal', 'Banyak kegiatan', 'Libur sekolah'][rand(0, 4)],
            ]);
        }
    }
}
