<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hospital;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {

        Hospital::create([
            'nama_rumah_sakit' => 'RSUP Dr. Hasan Sadikin Bandung',
            'alamat' => 'Jl. Pasteur No.38, Bandung',
            'email' => 'info@rshs-bandung.go.id',
            'telepon' => '022-2031953',
        ]);

        Hospital::create([
            'nama_rumah_sakit' => 'Santosa Hospital Bandung Central',
            'alamat' => 'Jl. Kebon Jati No.38, Bandung',
            'email' => 'info@sanhos.co.id',
            'telepon' => '022-2034001',
        ]);

        Hospital::create([
            'nama_rumah_sakit' => 'RS Mata Cicendo',
            'alamat' => 'Jl. Pajajaran, Bandung',
            'email' => 'info@cicendo.co.id',
            'telepon' => '022-2501234',
        ]);
    }
}
