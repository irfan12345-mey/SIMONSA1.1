<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Kebun;
use App\Models\Blok;
use App\Models\HasilPanen;
use App\Models\PetugasKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ==========================================
        // 1. DASHBOARD ADMIN
        // ==========================================
        if ($user->role === 'admin') {
            $totalPengguna = Pengguna::count();
            $totalKebun = Kebun::count();
            $totalBlok = Blok::count();
            $totalPanen = HasilPanen::sum('berat_tbs_kg');
            $totalCatatan = HasilPanen::count();

            $grafikAdmin = HasilPanen::select(
                DB::raw('DATE_FORMAT(tanggal_panen, "%Y-%m") as bulan'),
                DB::raw('SUM(berat_tbs_kg) as total')
            )
                ->groupBy('bulan')
                ->orderBy('bulan', 'desc')
                ->limit(6)
                ->get()
                ->reverse()
                ->values();

            $labels = $grafikAdmin->pluck('bulan');
            $dataPanen = $grafikAdmin->pluck('total');

            $komposisiPengguna = [
                'admin' => Pengguna::where('role', 'admin')->count(),
                'pemilik' => Pengguna::where('role', 'pemilik')->count(),
                'petugas' => Pengguna::where('role', 'petugas')->count(),
            ];

            $catatanTerbaru = HasilPanen::with(['blok.kebun', 'petugas'])
                ->latest()
                ->take(5)
                ->get();

            return view('pages.admin.dashboard', compact(
                'totalPengguna',
                'totalKebun',
                'totalBlok',
                'totalPanen',
                'totalCatatan',
                'labels',
                'dataPanen',
                'komposisiPengguna',
                'catatanTerbaru'
            ));
        } elseif ($user->role === 'pemilik') {
            // Ambil ID kebun milik pemilik ini
            $kebunIds = Kebun::where('id_pemilik', $user->id_pengguna)->pluck('id_kebun');
            $blokIds = Blok::whereIn('id_kebun', $kebunIds)->pluck('id_blok');

            // Ringkasan
            $totalPanen = HasilPanen::whereIn('id_blok', $blokIds)->sum('berat_tbs_kg');
            $totalCatatan = HasilPanen::whereIn('id_blok', $blokIds)->count();
            $totalBlok = $blokIds->count();

            // Data Grafik: Total panen per bulan (6 bulan terakhir)
            $grafikData = HasilPanen::select(
                DB::raw('DATE_FORMAT(tanggal_panen, "%Y-%m") as bulan'),
                DB::raw('SUM(berat_tbs_kg) as total')
            )
                ->whereIn('id_blok', $blokIds)
                ->groupBy('bulan')
                ->orderBy('bulan', 'desc')
                ->limit(6)
                ->get()
                ->reverse()
                ->values();

            $labels = $grafikData->pluck('bulan');
            $dataPanen = $grafikData->pluck('total');

            // 5 Catatan Terbaru untuk Admin
            $catatanTerbaru = HasilPanen::with(['blok.kebun', 'petugas'])->latest()->take(5)->get();

            return view('pages.admin.dashboard', compact(
                'totalPengguna', 'totalKebun', 'totalBlok', 'totalPanen', 'totalCatatan',
                'labels', 'dataPanen', 'catatanTerbaru'
            ));
        } 
        
        // ==========================================
        // 2. DASHBOARD PEMILIK KEBUN
        // ==========================================
        elseif ($user->role === 'pemilik') {
            $kebunIds = Kebun::where('id_pemilik', $user->id_pengguna)->pluck('id_kebun');
            $blokIds = Blok::whereIn('id_kebun', $kebunIds)->pluck('id_blok');

            $totalPanen = HasilPanen::whereIn('id_blok', $blokIds)->sum('berat_tbs_kg');
            $totalCatatan = HasilPanen::whereIn('id_blok', $blokIds)->count();
            $totalBlok = $blokIds->count();

            // Data Grafik Pemilik
            $grafikData = HasilPanen::select(
                DB::raw('DATE_FORMAT(tanggal_panen, "%Y-%m") as bulan'),
                DB::raw('SUM(berat_tbs_kg) as total')
            )
            ->whereIn('id_blok', $blokIds)
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->limit(6)
            ->get();

            $labels = $grafikData->pluck('bulan');
            $dataPanen = $grafikData->pluck('total');

            // Data Perbandingan Antarblok (P-05)
            $perbandinganBlok = HasilPanen::select(
                'id_blok',
                DB::raw('SUM(berat_tbs_kg) as total_panen')
            )
                ->whereIn('id_blok', $blokIds)
                ->groupBy('id_blok')
                ->with('blok.kebun')
                ->orderByDesc('total_panen')
                ->get();

            $blokChartLabels = $perbandinganBlok->take(8)->map(function ($item) {
                return ($item->blok->kebun->nama_kebun ?? '-') . ' (' . ($item->blok->kode_blok ?? '-') . ')';
            })->values();
            $blokChartData = $perbandinganBlok->take(8)->pluck('total_panen')->map(fn ($v) => (float) $v)->values();

            $kebunRingkasan = $perbandinganBlok->groupBy(fn ($item) => $item->blok->kebun->nama_kebun ?? 'Lainnya')
                ->map(fn ($rows) => (float) $rows->sum('total_panen'))
                ->sortDesc();
            $kebunChartLabels = $kebunRingkasan->keys()->values();
            $kebunChartData = $kebunRingkasan->values();
            // -------------------------------------------

            $pendingPetugas = PetugasKebun::with(['petugas', 'kebun'])
                ->where('id_pemilik', $user->id_pengguna)
                ->where('status', 'menunggu')
                ->latest()
                ->get();

            return view('pages.pemilik.dashboard', compact(
                'totalPanen',
                'totalCatatan',
                'totalBlok',
                'labels',
                'dataPanen',
                'perbandinganBlok',
                'pendingPetugas',
                'blokChartLabels',
                'blokChartData',
                'kebunChartLabels',
                'kebunChartData'
            ));
        } elseif ($user->role === 'petugas') {
            $approvedPemiliks = $user->approvedPemiliks();
            $activePemilikId = $user->activePemilikId();

            $panenQuery = HasilPanen::where('id_petugas', $user->id_pengguna);
            if ($activePemilikId !== null) {
                $panenQuery->whereHas('blok.kebun', function ($q) use ($activePemilikId) {
                    $q->where('id_pemilik', $activePemilikId);
                });
            }

            $totalCatatanSaya = (clone $panenQuery)->count();
            $totalPanenSaya = (clone $panenQuery)->sum('berat_tbs_kg');

            $catatanTerakhir = (clone $panenQuery)
                ->with('blok.kebun')
                ->latest()
                ->take(5)
                ->get();

            $grafikPetugas = (clone $panenQuery)->select(
                DB::raw('DATE_FORMAT(tanggal_panen, "%Y-%m") as bulan'),
                DB::raw('SUM(berat_tbs_kg) as total')
            )
                ->groupBy('bulan')
                ->orderBy('bulan', 'desc')
                ->limit(6)
                ->get()
                ->reverse()
                ->values();

            $labels = $grafikPetugas->pluck('bulan');
            $dataPanen = $grafikPetugas->pluck('total')->map(fn ($v) => (float) $v);

            $panenPerBlok = (clone $panenQuery)->select(
                'id_blok',
                DB::raw('SUM(berat_tbs_kg) as total_panen')
            )
                ->groupBy('id_blok')
                ->with('blok.kebun')
                ->orderByDesc('total_panen')
                ->take(8)
                ->get();

            $blokChartLabels = $panenPerBlok->map(function ($item) {
                return ($item->blok->kebun->nama_kebun ?? '-') . ' (' . ($item->blok->kode_blok ?? '-') . ')';
            })->values();
            $blokChartData = $panenPerBlok->pluck('total_panen')->map(fn ($v) => (float) $v)->values();

            $approvedKebunIds = $user->approvedKebunIds($activePemilikId);
            $kebunDikelola = Kebun::with('pemilik')
                ->whereIn('id_kebun', $approvedKebunIds)
                ->get();

            $pengajuanMenunggu = PetugasKebun::with(['pemilik', 'kebun'])
                ->where('id_petugas', $user->id_pengguna)
                ->where('status', 'menunggu')
                ->latest()
                ->get();

            return view('pages.petugas.dashboard', compact(
                'totalCatatanSaya',
                'totalPanenSaya',
                'catatanTerakhir',
                'kebunDikelola',
                'pengajuanMenunggu',
                'approvedPemiliks',
                'activePemilikId',
                'labels',
                'dataPanen',
                'blokChartLabels',
                'blokChartData'
            ));
        }

        abort(403);
    }
}