<?php

namespace App\Http\Controllers;

use App\Models\Blok;
use App\Models\Kebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlokController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $bloks = Blok::with('kebun')->get();
        } elseif ($user->role === 'petugas') {
            $activePemilikId = $user->activePemilikId();
            $approvedKebunIds = $user->approvedKebunIds($activePemilikId);
            $bloks = Blok::whereIn('id_kebun', $approvedKebunIds)->with('kebun.pemilik')->get();
        } else {
            // Ambil blok yang kebunnya milik pemilik yang login
            $bloks = Blok::whereHas('kebun', function ($query) use ($user) {
                $query->where('id_pemilik', $user->id_pengguna);
            })->with('kebun')->get();
        }

        $isAdmin = $user->role !== 'pemilik';
        $approvedPemiliks = $user->role === 'petugas' ? $user->approvedPemiliks() : collect();
        $activePemilikId = $user->role === 'petugas' ? $user->activePemilikId() : null;

        return view('pages.blok.index', compact('bloks', 'isAdmin', 'approvedPemiliks', 'activePemilikId'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'pemilik') abort(403);

        // Ambil kebun milik pemilik ini untuk ditampilkan di dropdown
        $kebuns = Kebun::where('id_pemilik', Auth::user()->id_pengguna)->get();
        return view('pages.blok.create', compact('kebuns'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'pemilik') abort(403);

        $request->validate([
            'id_kebun' => 'required|exists:kebun,id_kebun',
            'kode_blok' => 'required|string|max:50',
            'nama_blok' => 'nullable|string|max:100',
            'luas_hektare' => 'nullable|numeric',
        ]);

        // Validasi keamanan: pastikan pemilik hanya bisa menambah blok di kebunnya sendiri
        $kebun = Kebun::findOrFail($request->id_kebun);
        if ($kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403, 'Anda tidak berhak menambah blok di kebun ini.');
        }

        Blok::create($request->only(['id_kebun', 'kode_blok', 'nama_blok', 'luas_hektare']));

        return redirect()->route('blok.index')->with('success', 'Data blok berhasil ditambahkan.');
    }

    public function edit(Blok $blok)
    {
        if (Auth::user()->role !== 'pemilik' || $blok->kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403);
        }

        $kebuns = Kebun::where('id_pemilik', Auth::user()->id_pengguna)->get();
        return view('pages.blok.edit', compact('blok', 'kebuns'));
    }

    public function update(Request $request, Blok $blok)
    {
        if (Auth::user()->role !== 'pemilik' || $blok->kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403);
        }

        $request->validate([
            'id_kebun' => 'required|exists:kebun,id_kebun',
            'kode_blok' => 'required|string|max:50',
            'nama_blok' => 'nullable|string|max:100',
            'luas_hektare' => 'nullable|numeric',
        ]);

        $kebun = Kebun::findOrFail($request->id_kebun);
        if ($kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403, 'Anda tidak berhak memindahkan blok ke kebun ini.');
        }

        $blok->update($request->only(['id_kebun', 'kode_blok', 'nama_blok', 'luas_hektare']));

        return redirect()->route('blok.index')->with('success', 'Data blok berhasil diperbarui.');
    }

    public function destroy(Blok $blok)
    {
        if (Auth::user()->role !== 'pemilik' || $blok->kebun->id_pemilik !== Auth::user()->id_pengguna) {
            abort(403);
        }

        $blok->delete();

        return redirect()->route('blok.index')->with('success', 'Data blok berhasil dihapus.');
    }
}
