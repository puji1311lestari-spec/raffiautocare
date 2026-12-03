<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Raffi Auto Care',
            'email' => 'admin@raffiautocare.com',
            'password' => Hash::make('admin123'),
        ]);

        Profile::create([
            'nama_bengkel' => 'Raffi Auto Care',
            'deskripsi' => 'Bengkel mobil profesional untuk perawatan dan pemeriksaan kendaraan yang praktis dan terpercaya.',
            'visi_misi' => 'Memberikan pelayanan servis mobil terbaik, jujur, dan berkualitas tinggi di seluruh cabang kami.',
            'alamat' => "1. Cabang Depok: Jl. Proklamasi, Depok\n2. Cabang Cibinong: Jl. Cikaret, Cibinong\n3. Cabang Cibubur: Jl. Keramat Leuwinanggung, Cibubur",
            'telepon' => '0895704967070',
            'jam_operasional' => 'Buka Setiap Hari',
        ]);

        $this->call(ServiceSeeder::class);
    }
}