<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'surat_masuk';

    // Kolom yang bisa diisi
    protected $fillable = [
        'tanggal_masuk',
        'nomor_surat',
        'perihal',
        'pengirim',
        'disposisi',
        'foto',
    ];

    // Jika tabel tidak memiliki created_at / updated_at
    public $timestamps = false;
}
