<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Fakultas extends Model
{
    /** @use HasFactory<\Database\Factories\FakultasFactory> */
    use HasFactory, HasApiTokens;

    protected $table = 'fakultas';

    protected $fillable = [
        'nama',
        'lokasi_kampus_id'
    ];

    public function prodis()
    {
        return $this->hasMany(Prodi::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function lokasiKampus()
    {
        return $this->belongsTo(LokasiKampus::class);
    }
}
