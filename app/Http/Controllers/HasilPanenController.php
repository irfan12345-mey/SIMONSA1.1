<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Models\Blok;
use App\Models\PetugasKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HasilPanenController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Memulai query dasar
        $query = HasilPanen::with(['blok.kebun.pemilik', 'petugas']);

        $approvedPemiliks = collect();
        $activePemilikId = null;

        // Filter berdasarkan Role
        if ($user->role === 'admin') {
            // Admin lihat semua
        } elseif ($user->role === 'pemilik') {
            $query->whereHas('blok.kebun', function ($q) use ($user) {
                $q->where('id_pemilik', $user->id_pengguna);
            });
        } else {
            // Petugas hanya lihat yang dia input, dan fokus ke pemilik aktif jika dipilih
            $query->where('id_petugas', $user->id_pengguna);
            $approvedPemiliks = $user->approvedPemiliks();
            $activePemilikId = $user->activePemilikId();

            if ($activePemilikId !== null) {
                $query->whereHas('blok.kebun', function ($q) use ($activePemilikId) {
                    $q->where('id_pemilik', $activePemilikId);
                });
            }
        }

        // --- FITUR PENCARIAN & FILTER (T-04) ---

        // 1. Pencarian berdasarkan nama kebun atau kode blok
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('blok', function ($q) use ($search) {
                $q->where('kode_blok', 'like', "%{$search}%")
                    ->orWhereHas('kebun', function ($q2) use ($search) {
                        $q2->where('nama_kebun', 'like', "%{$search}%");
                    });
            });
        }

        // 2. Filter berdasarkan rentang tanggal (Dari - Sampai)
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_panen', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_panen', '<=', $request->sampai_tanggal);
        }

        // Urutkan dari yang terbaru
        $hasilPanens = $query->latest()->get();

        // Data grafik berdasarkan hasil panen yang sedang ditampilkan
        $chartData = $this->buildChartDatasets($hasilPanens);

        return view('pages.hasil-panen.index', array_merge(
            compact('hasilPanens', 'approvedPemiliks', 'activePemilikId'),
            $chartData
        ));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'petugas') {
            abort(403, 'Hanya Petugas yang bisa mencatat hasil panen.');
        }

        $approvedPemiliks = $user->approvedPemiliks();
        $activePemilikId = $user->activePemilikId();

        $pemilikBlokMap = [];
        foreach ($approvedPemiliks as $pemilik) {
            $kebunIds = $user->approvedKebunIdsForPemilik((int) $pemilik->id_pengguna);
            $pemilikBlokMap[(string) $pemilik->id_pengguna] = Blok::with('kebun')
                ->whereIn('id_kebun', $kebunIds)
                ->get()
                ->map(fn ($b) => [
                    'id_blok' => $b->id_blok,
                    'label' => ($b->kebun->nama_kebun ?? '-') . ' - Blok ' . $b->kode_blok,
                ])
                ->values();
        }

        $approvedKebunIds = $user->approvedKebunIds($activePemilikId);
        $bloks = Blok::with('kebun')->whereIn('id_kebun', $approvedKebunIds)->get();
        $hasApprovedKebun = $user->approvedKebunIds()->isNotEmpty();
        $pendingCount = PetugasKebun::where('id_petugas', $user->id_pengguna)
            ->where('status', 'menunggu')
            ->count();

        return view('pages.hasil-panen.create', compact(
            'bloks',
            'hasApprovedKebun',
            'pendingCount',
            'approvedPemiliks',
            'activePemilikId',
            'pemilikBlokMap'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'petugas') {
            abort(403);
        }

        $request->validate([
            'id_pemilik' => 'required|exists:pengguna,id_pengguna',
            'id_blok' => 'required|exists:blok,id_blok',
            'tanggal_panen' => 'required|date',
            'berat_tbs_kg' => 'required|numeric|min:0.1',
            'keterangan' => 'nullable|string',
        ]);

        $idPemilik = (int) $request->id_pemilik;
        $approvedPemiliks = $user->approvedPemiliks();
        if (!$approvedPemiliks->contains('id_pengguna', $idPemilik)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_pemilik' => 'Anda belum disetujui oleh pemilik kebun yang dipilih.']);
        }

        // Pastikan blok termasuk dalam kebun milik pemilik yang dipilih dan sudah disetujui
        $approvedKebunIds = $user->approvedKebunIdsForPemilik($idPemilik);
        $blok = Blok::with('kebun')->findOrFail($request->id_blok);
        if (!$approvedKebunIds->contains($blok->id_kebun) || (int) $blok->kebun?->id_pemilik !== $idPemilik) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_blok' => 'Blok yang dipilih tidak sesuai dengan kebun pemilik yang sedang Anda kerjakan atau belum disetujui.']);
        }

        // Pertahankan fokus pemilik yang dipilih saat ini
        session(['petugas_active_pemilik_id' => $idPemilik]);

        HasilPanen::create([
            'id_blok' => $request->id_blok,
            'id_petugas' => $user->id_pengguna,
            'tanggal_panen' => $request->tanggal_panen,
            'berat_tbs_kg' => $request->berat_tbs_kg,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('hasil-panen.index')->with('success', 'Catatan hasil panen berhasil ditambahkan.');
    }

    public function edit(HasilPanen $hasilPanen)
    {
        $user = Auth::user();
        if ($user->role !== 'petugas' || $hasilPanen->id_petugas !== $user->id_pengguna) {
            abort(403, 'Anda tidak berhak mengedit catatan ini.');
        }

        $approvedPemiliks = $user->approvedPemiliks();
        $recordPemilikId = $hasilPanen->blok?->kebun?->id_pemilik;

        $pemilikBlokMap = [];
        foreach ($approvedPemiliks as $pemilik) {
            $kebunIds = $user->approvedKebunIdsForPemilik((int) $pemilik->id_pengguna);
            $pemilikBlokMap[(string) $pemilik->id_pengguna] = Blok::with('kebun')
                ->whereIn('id_kebun', $kebunIds)
                ->get()
                ->map(fn ($b) => [
                    'id_blok' => $b->id_blok,
                    'label' => ($b->kebun->nama_kebun ?? '-') . ' - Blok ' . $b->kode_blok,
                ])
                ->values();
        }

        $approvedKebunIds = $recordPemilikId
            ? $user->approvedKebunIdsForPemilik((int) $recordPemilikId)
            : $user->approvedKebunIds();
        $bloks = Blok::with('kebun')->whereIn('id_kebun', $approvedKebunIds)->get();

        return view('pages.hasil-panen.edit', compact(
            'hasilPanen',
            'bloks',
            'approvedPemiliks',
            'recordPemilikId',
            'pemilikBlokMap'
        ));
    }

    public function update(Request $request, HasilPanen $hasilPanen)
    {
        $user = Auth::user();
        if ($user->role !== 'petugas' || $hasilPanen->id_petugas !== $user->id_pengguna) {
            abort(403);
        }

        $request->validate([
            'id_pemilik' => 'required|exists:pengguna,id_pengguna',
            'id_blok' => 'required|exists:blok,id_blok',
            'tanggal_panen' => 'required|date',
            'berat_tbs_kg' => 'required|numeric|min:0.1',
            'keterangan' => 'nullable|string',
        ]);

        $idPemilik = (int) $request->id_pemilik;
        if (!$user->approvedPemiliks()->contains('id_pengguna', $idPemilik)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_pemilik' => 'Pemilik kebun yang dipilih belum menyetujui Anda.']);
        }

        $approvedKebunIds = $user->approvedKebunIdsForPemilik($idPemilik);
        $blok = Blok::with('kebun')->findOrFail($request->id_blok);
        if (!$approvedKebunIds->contains($blok->id_kebun) || (int) $blok->kebun?->id_pemilik !== $idPemilik) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_blok' => 'Blok tidak sesuai dengan pemilik kebun yang dipilih atau belum disetujui.']);
        }

        $hasilPanen->update($request->only(['id_blok', 'tanggal_panen', 'berat_tbs_kg', 'keterangan']));

        return redirect()->route('hasil-panen.index')->with('success', 'Catatan hasil panen berhasil diperbarui.');
    }

    public function destroy(HasilPanen $hasilPanen)
    {
        if (Auth::user()->role !== 'petugas' || $hasilPanen->id_petugas !== Auth::user()->id_pengguna) {
            abort(403);
        }

        $hasilPanen->delete();

        return redirect()->route('hasil-panen.index')->with('success', 'Catatan hasil panen berhasil dihapus.');
    }

    // ==========================================
    // FUNGSI BARU: UNTUK MENAMPILKAN LAPORAN
    // ==========================================
    public function laporan(Request $request)
    {
        $user = Auth::user();

        // Ambil input filter (default: bulan & tahun saat ini)
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $query = HasilPanen::with(['blok.kebun.pemilik', 'petugas'])
            ->whereMonth('tanggal_panen', $bulan)
            ->whereYear('tanggal_panen', $tahun);

        $approvedPemiliks = collect();
        $activePemilikId = null;
        $activePemilik = null;

        // Filter data sesuai role yang login
        if ($user->role === 'petugas') {
            $query->where('id_petugas', $user->id_pengguna);
            $approvedPemiliks = $user->approvedPemiliks();
            $activePemilikId = $user->activePemilikId();

            if ($activePemilikId !== null) {
                $activePemilik = $approvedPemiliks->firstWhere('id_pengguna', $activePemilikId);
                $query->whereHas('blok.kebun', function ($q) use ($activePemilikId) {
                    $q->where('id_pemilik', $activePemilikId);
                });
            }
        } elseif ($user->role === 'pemilik') {
            $query->whereHas('blok.kebun', function ($q) use ($user) {
                $q->where('id_pemilik', $user->id_pengguna);
            });
        }

        $laporans = $query->orderBy('tanggal_panen', 'asc')->get();
        $totalBerat = $laporans->sum('berat_tbs_kg');
        $chartData = $this->buildChartDatasets($laporans);

        return view('pages.hasil-panen.laporan', array_merge(
            compact(
                'laporans',
                'bulan',
                'tahun',
                'totalBerat',
                'approvedPemiliks',
                'activePemilikId',
                'activePemilik'
            ),
            $chartData
        ));
    }

    /**
     * Menyusun dataset grafik tren tanggal dan distribusi blok dari koleksi hasil panen.
     */
    private function buildChartDatasets($items): array
    {
        $perTanggal = $items
            ->groupBy(fn ($item) => \Carbon\Carbon::parse($item->tanggal_panen)->format('Y-m-d'))
            ->sortKeys();

        $chartTanggalLabels = $perTanggal->keys()
            ->map(fn ($tgl) => \Carbon\Carbon::parse($tgl)->format('d M Y'))
            ->values();
        $chartTanggalData = $perTanggal
            ->map(fn ($rows) => (float) $rows->sum('berat_tbs_kg'))
            ->values();

        $perBlok = $items
            ->groupBy(function ($item) {
                return ($item->blok->kebun->nama_kebun ?? '-') . ' (' . ($item->blok->kode_blok ?? '-') . ')';
            })
            ->map(fn ($rows) => (float) $rows->sum('berat_tbs_kg'))
            ->sortDesc()
            ->take(8);

        $chartBlokLabels = $perBlok->keys()->values();
        $chartBlokData = $perBlok->values();

        return compact('chartTanggalLabels', 'chartTanggalData', 'chartBlokLabels', 'chartBlokData');
    }
}
