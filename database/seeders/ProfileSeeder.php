<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::create([
            'nama_desa' => 'Desa Contoh Jaya',
            'sejarah' => 'Desa ini berdiri sejak tahun 1900-an...',
            'visi' => 'Mewujudkan desa yang mandiri, maju, dan sejahtera.',
            'misi' => "1. Meningkatkan pelayanan masyarakat.\n2. Memajukan ekonomi desa.",
            'geografis' => 'Terletak di kaki gunung dengan luas wilayah 500 Ha.',
            'demografi' => 'Jumlah penduduk 3500 jiwa, terdiri dari 1800 laki-laki dan 1700 perempuan.',
            'alamat' => 'Jl. Raya Desa No. 123, Kecamatan Makmur, Kabupaten Sejahtera',
            'telepon' => '0812-3456-7890',
            'email' => 'kontak@desacontohjaya.id',
        ]);
    }
}
