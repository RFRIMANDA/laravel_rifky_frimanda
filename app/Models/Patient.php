<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patient';

    protected $fillable = [
        'nama_pasien',
        'alamat',
        'no_telpon',
        'hospital_id',
    ];

    public function rumahSakit()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }
}
