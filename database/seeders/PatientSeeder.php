<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        Patient::create([
            'nama_pasien' => 'Budi Santoso',
            'alamat'      => 'Jl. Cihampelas No.123, Bandung',
            'no_telpon'   => '081234567890',
            'hospital_id' => 1,
        ]);

        Patient::create([
            'nama_pasien' => 'Siti Aminah',
            'alamat'      => 'Jl. Asia Afrika No.45, Bandung',
            'no_telpon'   => '081298765432',
            'hospital_id' => 2,
        ]);
    }
}
