<?php

namespace Database\Seeders;

use App\Models\Instruktur;
use Illuminate\Database\Seeder;

class InstrukturSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coaches = [
            [
                'nama'    => 'Coach Hendra Setiawan',
                'lisensi' => 'LIS-BAD-001',
                'cabang'  => 'Badminton',
                'telepon' => '081298765432',
            ],
            [
                'nama'    => 'Coach Bambang Bayu Saptaji',
                'lisensi' => 'LIS-FUT-002',
                'cabang'  => 'Futsal',
                'telepon' => '081387654321',
            ],
            [
                'nama'    => 'Coach Daniel Wenas',
                'lisensi' => 'LIS-BSK-003',
                'cabang'  => 'Basket',
                'telepon' => '081123456789',
            ],
            [
                'nama'    => 'Coach Berllian Marsheilla',
                'lisensi' => 'LIS-VOL-004',
                'cabang'  => 'Voli',
                'telepon' => '085712345678',
            ],
            [
                'nama'    => 'Coach Christopher Rungkat',
                'lisensi' => 'LIS-TEN-005',
                'cabang'  => 'Tenis',
                'telepon' => '081898761234',
            ],
            [
                'nama'    => 'Coach I Gede Siman Sudartawa',
                'lisensi' => 'LIS-RNG-006',
                'cabang'  => 'Renang',
                'telepon' => '082156789012',
            ],
        ];

        foreach ($coaches as $coach) {
            Instruktur::firstOrCreate(
                ['lisensi' => $coach['lisensi']],
                $coach
            );
        }
    }
}
