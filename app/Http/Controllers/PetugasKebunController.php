<?php

namespace App\Http\Controllers;

use App\Models\Kebun;
use App\Models\Pengguna;
use App\Models\PetugasKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasKebunController extends Controller
{
    /**
     * Petugas mengajukan penempatan kerja ke pemilik kebun (dan opsional kebun spesifik).
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'petugas') {
            abort(403, 'Hanya Petugas Panen yang dapat mengajukan penempatan kebun.');
        }

        $request->validate([
            'id_pemilik' => 'required|exists:pengguna,id_pengguna',
            'id_kebun' => 'nullable|exists:kebun,id_kebun',
            'catatan_petugas' => 'nullable|string|max:255',
        ]);

        $pemilik = Pengguna::where('id_pengguna', $request->id_pemilik)
            ->where('role', 'pemilik')
            ->where('status_akun', 'aktif')
            ->first();

        if (!$pemilik) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_pemilik' => 'Pemilik kebun yang dipilih tidak valid atau belum aktif.']);
        }

        $idKebun = $request->filled('id_kebun') ? (int) $request->id_kebun : null;

        if ($idKebun !== null) {
            $kebunMilikPemilik = Kebun::where('id_kebun', $idKebun)
                ->where('id_pemilik', $pemilik->id_pengguna)
                ->exists();

            if (!$kebunMilikPemilik) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['id_kebun' => 'Kebun yang dipilih tidak sesuai dengan pemilik kebun tersebut.']);
            }
        }

        // Cegah pengajuan duplikat yang masih menunggu atau sudah diterima
        $sudahAdaSemuaKebun = PetugasKebun::where('id_petugas', $user->id_pengguna)
            ->where('id_pemilik', $pemilik->id_pengguna)
            ->whereNull('id_kebun')
            ->whereIn('status', ['menunggu', 'diterima'])
            ->exists();

        $sudahAdaKebunSama = PetugasKebun::where('id_petugas', $user->id_pengguna)
            ->where('id_pemilik', $pemilik->id_pengguna)
            ->where('id_kebun', $idKebun)
            ->whereIn('status', ['menunggu', 'diterima'])
            ->exists();

        if ($sudahAdaSemuaKebun || $sudahAdaKebunSama) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Anda sudah memiliki pengajuan yang masih menunggu persetujuan atau sudah diterima untuk pemilik/kebun ini.');
        }

        PetugasKebun::create([
            'id_petugas' => $user->id_pengguna,
            'id_pemilik' => $pemilik->id_pengguna,
            'id_kebun' => $idKebun,
            'status' => 'menunggu',
            'catatan_petugas' => $request->catatan_petugas,
        ]);

        return redirect()->route('kebun.index')->with(
            'success',
            'Pengajuan bekerja pada ' . $pemilik->nama . ' berhasil dikirim. Menunggu persetujuan pemilik kebun.'
        );
    }

    /**
     * Halaman daftar pengajuan dan pekerja terdaftar untuk Pemilik Kebun.
     */
    public function pemilikIndex()
    {
        $user = Auth::user();
        if ($user->role !== 'pemilik') {
            abort(403, 'Hanya Pemilik Kebun yang dapat mengakses halaman persetujuan pekerja.');
        }

        $pengajuans = PetugasKebun::with(['petugas', 'kebun'])
            ->where('id_pemilik', $user->id_pengguna)
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 1 WHEN 'diterima' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        $kebuns = Kebun::where('id_pemilik', $user->id_pengguna)
            ->orderBy('nama_kebun')
            ->get();

        return view('pages.pemilik.petugas.index', compact('pengajuans', 'kebuns'));
    }

    /**
     * Pemilik menerima pengajuan petugas panen.
     */
    public function approve(Request $request, PetugasKebun $petugasKebun)
    {
        $user = Auth::user();
        if ($user->role !== 'pemilik' || $petugasKebun->id_pemilik !== $user->id_pengguna) {
            abort(403, 'Anda tidak berhak menyetujui pengajuan ini.');
        }

        $request->validate([
            'id_kebun' => 'nullable|exists:kebun,id_kebun',
            'catatan_pemilik' => 'nullable|string|max:255',
        ]);

        $idKebun = $request->filled('id_kebun') ? (int) $request->id_kebun : null;
        if ($idKebun !== null) {
            $validKebun = Kebun::where('id_kebun', $idKebun)
                ->where('id_pemilik', $user->id_pengguna)
                ->exists();

            if (!$validKebun) {
                abort(403, 'Kebun yang dipilih bukan milik Anda.');
            }
        }

        $petugasKebun->update([
            'id_kebun' => $idKebun,
            'status' => 'diterima',
            'catatan_pemilik' => $request->catatan_pemilik,
            'approved_at' => now(),
        ]);

        return redirect()->back()->with(
            'success',
            'Petugas ' . ($petugasKebun->petugas->nama ?? '') . ' telah diterima untuk mengelola kebun Anda.'
        );
    }

    /**
     * Pemilik menolak pengajuan petugas panen.
     */
    public function reject(Request $request, PetugasKebun $petugasKebun)
    {
        $user = Auth::user();
        if ($user->role !== 'pemilik' || $petugasKebun->id_pemilik !== $user->id_pengguna) {
            abort(403, 'Anda tidak berhak menolak pengajuan ini.');
        }

        $request->validate([
            'catatan_pemilik' => 'nullable|string|max:255',
        ]);

        $petugasKebun->update([
            'status' => 'ditolak',
            'catatan_pemilik' => $request->catatan_pemilik,
            'approved_at' => null,
        ]);

        return redirect()->back()->with(
            'success',
            'Pengajuan dari ' . ($petugasKebun->petugas->nama ?? 'petugas') . ' telah ditolak.'
        );
    }

    /**
     * Petugas membatalkan pengajuannya, atau Pemilik mencabut akses petugas.
     */
    public function destroy(PetugasKebun $petugasKebun)
    {
        $user = Auth::user();
        $bolehHapus = ($user->role === 'petugas' && $petugasKebun->id_petugas === $user->id_pengguna)
            || ($user->role === 'pemilik' && $petugasKebun->id_pemilik === $user->id_pengguna);

        if (!$bolehHapus) {
            abort(403, 'Anda tidak berhak menghapus data penempatan ini.');
        }

        $petugasKebun->delete();

        if ($user->role === 'petugas' && (int) session('petugas_active_pemilik_id') === (int) $petugasKebun->id_pemilik) {
            if (!$user->approvedPemiliks()->contains('id_pengguna', (int) $petugasKebun->id_pemilik)) {
                session()->forget('petugas_active_pemilik_id');
            }
        }

        $pesan = $user->role === 'pemilik'
            ? 'Akses petugas berhasil dicabut.'
            : 'Pengajuan penempatan kebun berhasil dihapus.';

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * Petugas memilih atau mengganti pemilik kebun yang sedang aktif dikerjakan.
     */
    public function setActivePemilik(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'petugas') {
            abort(403);
        }

        if (!$request->filled('id_pemilik')) {
            session()->forget('petugas_active_pemilik_id');
            return redirect()->back()->with('success', 'Filter fokus pemilik kebun direset ke semua pemilik.');
        }

        $idPemilik = (int) $request->id_pemilik;
        $pemilik = $user->approvedPemiliks()->firstWhere('id_pengguna', $idPemilik);

        if (!$pemilik) {
            return redirect()->back()->with('error', 'Pemilik kebun tersebut belum menyetujui Anda.');
        }

        session(['petugas_active_pemilik_id' => $idPemilik]);

        return redirect()->back()->with('success', 'Fokus kerja aktif dialihkan ke kebun milik ' . $pemilik->nama . '.');
    }
}
