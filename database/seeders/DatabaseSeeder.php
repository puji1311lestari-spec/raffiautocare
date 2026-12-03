<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Service;
use App\Models\Article;
use App\Models\Gallery;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Raffi Auto Care',
            'email'    => 'admin@raffiautocare.com',
            'password' => bcrypt('admin123'),
        ]);

        Profile::create([
            'nama_bengkel'    => 'Raffi Auto Care',
            'deskripsi'       => 'Bengkel mobil profesional untuk perawatan dan pemeriksaan kendaraan yang praktis dan terpercaya.',
            'visi_misi'       => 'Memberikan pelayanan servis mobil terbaik, jujur, dan berkualitas tinggi di seluruh cabang kami.',
            'alamat'          => "1. Cabang Depok: Jl. Proklamasi, Depok\n2. Cabang Cibinong: Jl. Cikaret, Cibinong\n3. Cabang Cibubur: Jl. Keramat Leuwinanggung, Cibubur",
            'telepon'         => '0895704967070',
            'jam_operasional' => 'Buka Setiap Hari',
        ]);

        Service::insert([
            [
                'name'        => 'Service Berkala - Oli 3 Liter',
                'description' => 'Perawatan berkala kendaraan dengan penggunaan oli sebanyak 3 lt.',
                'price'       => '800.000',
                'image'       => 'serviceberkala.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Service Berkala - Oli 4 Liter',
                'description' => 'Perawatan berkala kendaraan dengan penggunaan oli sebanyak 4 liter.',
                'price'       => 'Rp900.000',
                'image'       => 'serviceberkala.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Ganti Oli 3 Liter',
                'description' => 'Penggantian oli mesin mobil sebanyak 3 liter.',
                'price'       => 'Rp350.000',
                'image'       => 'gantioli.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Ganti Oli 4 Liter',
                'description' => 'Penggantian oli mesin mobil sebanyak 4 liter.',
                'price'       => 'Rp450.000',
                'image'       => 'gantioli.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Tune Up Manual',
                'description' => 'Perawatan dan pemeriksaan mesin dengan metode manual.',
                'price'       => 'Rp350.000',
                'image'       => 'tuneup.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Tune Up Menggunakan Mesin',
                'description' => 'Perawatan dan pemeriksaan mesin menggunakan peralatan mesin.',
                'price'       => 'Rp400.000',
                'image'       => 'tuneup.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Tune Up Mesin + Pembersihan Pullpump',
                'description' => 'Tune up menggunakan mesin disertai pembersihan pullpump.',
                'price'       => 'Rp500.000',
                'image'       => 'tuneup.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Pemeriksaan Rem',
                'description' => 'Pemeriksaan kondisi sistem pengereman kendaraan.',
                'price'       => 'Rp150.000',
                'image'       => 'cekrem.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

        Article::insert([
            [
                'judul'      => 'Kapan Waktu yang Tepat untuk Ganti Oli Mobil kamu?',
                'konten'     => 'Penggantian oli mesin secara rutin setiap 5.000 hingga 10.000 km sangat penting untuk menjaga suhu mesin tetap stabil, mencegah gesekan berlebih, dan memperpanjang usia komponen mesin kendaraan Anda.',
                'penulis'    => 'Admin Raffi Auto Care',
                'gambar'     => 'images/service/gantioli.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul'      => 'Tanda-Tanda Kampas Rem Mobil Mulai Habis',
                'konten'     => 'Perhatikan bunyi decitan saat mengerem, pedal rem yang terasa lebih dalam, atau getaran pada setir. Segera lakukan pemeriksaan sistem pengereman di bengkel terdekat demi keselamatan berkendara.',
                'penulis'    => 'Mekanik Senior',
                'gambar'     => 'images/service/cekrem.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul'      => 'Manfaat Tune Up Berkala untuk Performa Mesin',
                'konten'     => 'Tune up mengembalikan setelan mesin ke kondisi optimal, membersihkan ruang bakar serta injektor, sehingga tarikan mobil kembali responsif dan konsumsi bahan bakar lebih irit.',
                'penulis'    => 'Admin Raffi Auto Care',
                'gambar'     => 'images/service/tuneup.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Gallery::insert([
            [
                'judul_foto' => 'Layanan Service Berkala Cabang Depok',
                'keterangan' => 'Pengecekan rutin mesin dan penggantian oli oleh teknisi berpengalaman di cabang Jl. Proklamasi, Depok.',
                'gambar'     => 'images/service/serviceberkala.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul_foto' => 'Pemeriksaan Sistem Pengereman',
                'keterangan' => 'Pengecekan ketebalan kampas rem dan minyak rem untuk memastikan keamanan perjalanan pelanggan.',
                'gambar'     => 'images/service/cekrem.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul_foto' => 'Tune Up Mesin Menggunakan Peralatan Modern',
                'keterangan' => 'Proses diagnosa dan pembersihan komponen mesin secara menyeluruh di Raffi Auto Care.',
                'gambar'     => 'images/service/tuneup.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}