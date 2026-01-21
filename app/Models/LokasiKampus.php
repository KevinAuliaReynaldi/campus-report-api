<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class LokasiKampus extends Model
{
    /** @use HasFactory<\Database\Factories\LokasiKampusFactory> */
    use HasFactory  , HasApiTokens;

    protected $table = 'lokasi_kampuses';

    protected $fillable = [
        'nama'
    ];

    // Relasi ke Fakultas
    public function fakultas()
    {
        return $this->hasMany(Fakultas::class);
    }

    // Relasi ke User
    public function users()
    {
        return $this->hasMany(User::class, 'lokasi_kampus_id');
    }

    // Relasi ke Report
    public function reports()
    {
        return $this->hasMany(Report::class, 'lokasi_kampus_id');
    }
}
