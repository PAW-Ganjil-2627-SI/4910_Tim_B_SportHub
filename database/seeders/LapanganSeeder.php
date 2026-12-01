<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lapangan::updateOrCreate(
            ['nama_lapangan' => 'Lapangan Futsal Arena A'],
            [
                'jenis_olahraga' => 'Futsal',
                'jenis_lantai'   => 'Vinyl',
                'ukuran'         => '25 x 15 meter',
                'status_fisik'   => 'Baik',
            ]
        );

        Lapangan::updateOrCreate(
            ['nama_lapangan' => 'Lapangan Basket Utama'],
            [
                'jenis_olahraga' => 'Basket',
                'jenis_lantai'   => 'Kayu',
                'ukuran'         => '28 x 15 meter',
                'status_fisik'   => 'Baik',
            ]
        );

        Lapangan::updateOrCreate(
            ['nama_lapangan' => 'Court Badminton Hall 1'],
            [
                'jenis_olahraga' => 'Badminton',
                'jenis_lantai'   => 'Vinyl',
                'ukuran'         => '13.4 x 6.1 meter',
                'status_fisik'   => 'Perlu Perbaikan',
            ]
        );

        Lapangan::updateOrCreate(
            ['nama_lapangan' => 'Lapangan Voli Outdoor'],
            [
                'jenis_olahraga' => 'Voli',
                'jenis_lantai'   => 'Semen',
                'ukuran'         => '18 x 9 meter',
                'status_fisik'   => 'Rusak',
            ]
        );
    }
}
