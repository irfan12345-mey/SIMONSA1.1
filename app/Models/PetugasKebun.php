<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetugasKebun extends Model
{
    use HasFactory;

    protected $table = 'petugas_kebun';
    protected $primaryKey = 'id_petugas_kebun';

    protected $fillable = [
        'id_petugas',
        'id_pemilik',
        'id_kebun',
        'status',
        'catatan_petugas',
        'catatan_pemilik',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function petugas()
    {
        return $this->belongsTo(Pengguna::class, 'id_petugas', 'id_pengguna');
    }

    public function pemilik()
    {
        return $this->belongsTo(Pengguna::class, 'id_pemilik', 'id_pengguna');
    }

    public function kebun()
    {
        return $this->belongsTo(Kebun::class, 'id_kebun', 'id_kebun');
    }
}
