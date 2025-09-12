<?php

namespace Database\Seeders;

use App\Models\Aparatur;
use Illuminate\Database\Seeder;

class AparaturSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Budi Santoso', 'position' => 'Kepala Desa', 'phone' => '081234567800', 'email' => 'budi@desa.test', 'group' => 'Kepala Desa', 'sort_order' => 1],
            ['name' => 'Siti Aminah', 'position' => 'Sekretaris Desa', 'phone' => '081234567801', 'email' => 'siti@desa.test', 'group' => 'Sekretariat', 'sort_order' => 1],
            ['name' => 'Agus Wijaya', 'position' => 'Kepala Urusan Pemerintahan', 'phone' => '081234567802', 'email' => 'agus@desa.test', 'group' => 'Urusan', 'sort_order' => 1],
            ['name' => 'Nurhayati', 'position' => 'Kepala Urusan Kesejahteraan', 'phone' => '081234567803', 'email' => 'nur@desa.test', 'group' => 'Urusan', 'sort_order' => 2],
        ];

        foreach ($data as $row) {
            Aparatur::create($row);
        }
    }
}
