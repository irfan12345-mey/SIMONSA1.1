<?php

namespace App\Http\Controllers;

use App\Models\Kebun;
use App\Models\Pengguna;
use App\Models\PetugasKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KebunController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $isPetugas = $user->role === 'petugas';

        $query = Kebun::with('pemilik')->withCount('blok');

        // Filter berdasarkan Role
        $activePemilikId = null;
        if ($isAdmin) {
            // Admin melihat semua kebun
        } elseif ($isPetugas) {
            // Petugas hanya melihat kebun yang sudah disetujui oleh pemilik kebun (fokus ke pemilik aktif jika dipilih)
            $activePemilikId = $user->activePemilikId();
            $approvedKebunIds = $user->approvedKebunIds($activePemilikId);
            $query->whereIn('id_kebun', $approvedKebunIds);
        } else {
            // Pemilik hanya melihat kebun miliknya sendiri
            $query->where('id_pemilik', $user->id_pengguna);
        }

        // Fitur Pencarian (dibungkus closure agar tidak membocorkan filter role)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kebun', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        $kebuns = $query->get();

        if ($isPetugas) {
            $pemiliks = Pengguna::where('role', 'pemilik')
                ->where('status_akun', 'aktif')
                ->with(['kebun' => function ($q) {
                    $q->orderBy('nama_kebun');
                }])
                ->orderBy('nama')
                ->get();

            $riwayatPengajuan = PetugasKebun::with(['pemilik', 'kebun'])
                ->where('id_petugas', $user->id_pengguna)
                ->latest()
                ->get();

            $approvedPemiliks = $user->approvedPemiliks();

            return view('pages.kebun.index', compact(
                'kebuns',
                'isAdmin',
                'isPetugas',
                'pemiliks',
                'riwayatPengajuan',
                'approvedPemiliks',
                'activePemilikId'
            ));
        }

        $pendingPetugasCount = $user->role === 'pemilik'
            ? PetugasKebun::where('id_pemilik', $user->id_pengguna)->where('status', 'menunggu')->count()
            : 0;

        return view('pages.kebun.index', compact('kebuns', 'isAdmin', 'isPetugas', 'pendingPetugasCount'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'pemilik') {
            abort(403, 'Hanya Pemilik Kebun yang diizinkan menambah data kebun.');
        }

        return view('pages.kebun.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'pemilik') {
            abort(403, 'Hanya Pemilik Kebun yang diizinkan menyimpan data kebun.');
        }

        $request->validate([
            'nama_kebun' => 'required|string|max:100',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Kebun::create([
            'id_pemilik' => Auth::user()->id_pengguna,
            'nama_kebun' => $request->nama_kebun,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('kebun.index')->with('success', 'Data kebun berhasil ditambahkan.');
    }

    public function edit(Kebun $kebun)
    {
        if (Auth::user()->role !== 'pemilik' || $kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini.');
        }

        return view('pages.kebun.edit', compact('kebun'));
    }

    public function update(Request $request, Kebun $kebun)
    {
        if (Auth::user()->role !== 'pemilik' || $kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah data ini.');
        }

        $request->validate([
            'nama_kebun' => 'required|string|max:100',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $kebun->update($request->only(['nama_kebun', 'lokasi', 'keterangan']));

        return redirect()->route('kebun.index')->with('success', 'Data kebun berhasil diperbarui.');
    }

    public function destroy(Kebun $kebun)
    {
        if (Auth::user()->role !== 'pemilik' || $kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data ini.');
        }

        $kebun->delete();

        return redirect()->route('kebun.index')->with('success', 'Data kebun berhasil dihapus.');
    }
}
