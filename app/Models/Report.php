<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'user_id',
        'kategori',
        'deskripsi',
        'foto',
        'status',
        'notes_balasan',
        'lokasi_kampus_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(LokasiKampus::class, 'lokasi_kampus_id');
    }
}
