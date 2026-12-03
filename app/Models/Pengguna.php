<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Wajib untuk Login
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasProfilePhoto, TwoFactorAuthenticatable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    // Relasi
    public function kebun()
    {
        return $this->hasMany(Kebun::class, 'id_pemilik', 'id_pengguna');
    }

    public function penugasanPetugas()
    {
        return $this->hasMany(PetugasKebun::class, 'id_petugas', 'id_pengguna');
    }

    public function pengajuanPekerja()
    {
        return $this->hasMany(PetugasKebun::class, 'id_pemilik', 'id_pengguna');
    }

    /**
     * Daftar pemilik kebun yang telah menyetujui petugas ini.
     */
    public function approvedPemiliks()
    {
        if ($this->role !== 'petugas') {
            return collect();
        }

        $pemilikIds = $this->penugasanPetugas()
            ->where('status', 'diterima')
            ->pluck('id_pemilik')
            ->unique();

        if ($pemilikIds->isEmpty()) {
            return collect();
        }

        return self::whereIn('id_pengguna', $pemilikIds)
            ->where('role', 'pemilik')
            ->orderBy('nama')
            ->get();
    }

    /**
     * Daftar ID kebun yang sah dikelola petugas untuk pemilik kebun tertentu.
     */
    public function approvedKebunIdsForPemilik(int $idPemilik)
    {
        if ($this->role !== 'petugas') {
            return collect();
        }

        $penugasanDiterima = $this->penugasanPetugas()
            ->where('status', 'diterima')
            ->where('id_pemilik', $idPemilik)
            ->get();

        if ($penugasanDiterima->isEmpty()) {
            return collect();
        }

        $kebunIds = collect();

        foreach ($penugasanDiterima as $item) {
            if ($item->id_kebun) {
                $validKebun = Kebun::where('id_kebun', $item->id_kebun)
                    ->where('id_pemilik', $idPemilik)
                    ->pluck('id_kebun');
                $kebunIds = $kebunIds->merge($validKebun);
            } else {
                $semuaKebunPemilik = Kebun::where('id_pemilik', $idPemilik)
                    ->pluck('id_kebun');
                $kebunIds = $kebunIds->merge($semuaKebunPemilik);
            }
        }

        return $kebunIds->unique()->values();
    }

    /**
     * Pemilik kebun yang sedang aktif dipilih petugas (atau otomatis jika hanya 1 pemilik).
     */
    public function activePemilikId(): ?int
    {
        if ($this->role !== 'petugas') {
            return null;
        }

        $approvedPemiliks = $this->approvedPemiliks();
        if ($approvedPemiliks->count() === 1) {
            return (int) $approvedPemiliks->first()->id_pengguna;
        }

        $sessionId = session('petugas_active_pemilik_id');
        if ($sessionId && $approvedPemiliks->contains('id_pengguna', (int) $sessionId)) {
            return (int) $sessionId;
        }

        return null;
    }

    /**
     * Daftar ID kebun yang sah dikelola oleh petugas berdasarkan persetujuan pemilik kebun.
     */
    public function approvedKebunIds(?int $idPemilik = null)
    {
        if ($this->role !== 'petugas') {
            return collect();
        }

        if ($idPemilik !== null) {
            return $this->approvedKebunIdsForPemilik($idPemilik);
        }

        $penugasanDiterima = $this->penugasanPetugas()
            ->where('status', 'diterima')
            ->get();

        if ($penugasanDiterima->isEmpty()) {
            return collect();
        }

        $kebunIds = collect();

        foreach ($penugasanDiterima as $item) {
            if ($item->id_kebun) {
                $validKebun = Kebun::where('id_kebun', $item->id_kebun)
                    ->where('id_pemilik', $item->id_pemilik)
                    ->pluck('id_kebun');
                $kebunIds = $kebunIds->merge($validKebun);
            } else {
                $semuaKebunPemilik = Kebun::where('id_pemilik', $item->id_pemilik)
                    ->pluck('id_kebun');
                $kebunIds = $kebunIds->merge($semuaKebunPemilik);
            }
        }

        return $kebunIds->unique()->values();
    }
}