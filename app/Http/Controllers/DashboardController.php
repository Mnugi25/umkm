<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalPendapatan = Transaksi::sum('total_harga');
        $totalTransaksi = Transaksi::count();
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();

        // Hitung persentase kenaikan/penurunan pendapatan bulan ini vs bulan lalu
        $pendapatanBulanIni = Transaksi::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total_harga');
        $pendapatanBulanLalu = Transaksi::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('total_harga');

        $persentasePerubahan = 0;
        if ($pendapatanBulanLalu > 0) {
            $persentasePerubahan = (($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100;
        } elseif ($pendapatanBulanIni > 0) {
            $persentasePerubahan = 100;
        }

        // Hitung total produk dengan stok menipis
        $totalStokMenipis = Barang::where('stok', '<=', 5)->count();

        // Ambil 5 transaksi terbaru
        $transaksiTerbaru = Transaksi::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Kinerja Kasir: Urutkan berdasarkan total nominal penjualan tertinggi
        $kinerjaKasir = Transaksi::select('user_id', DB::raw('COUNT(id) as total_transaksi'), DB::raw('SUM(total_harga) as total_nominal'))
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_nominal')
            ->limit(5)
            ->get();

        // Ringkasan Kategori: Hitung jumlah jenis barang & total stok per kategori
        $kategoriSummary = Barang::select('kategori_id', DB::raw('COUNT(id) as total_produk'), DB::raw('SUM(stok) as total_stok'))
            ->with('kategori')
            ->groupBy('kategori_id')
            ->orderByDesc('total_produk')
            ->limit(5)
            ->get();

        // Ambil data penjualan berdasarkan filter untuk chart
        $chartFilter = $request->input('chart_filter', '7_days');
        $salesData = [
            'labels' => [],
            'data' => []
        ];

        if ($chartFilter === '1_year') {
            // Group by Month (12 bulan terakhir)
            for ($i = 11; $i >= 0; $i--) {
                $monthStart = now()->subMonths($i)->startOfMonth();
                $monthEnd = now()->subMonths($i)->endOfMonth();
                $label = now()->subMonths($i)->translatedFormat('F Y');
                $sum = Transaksi::whereBetween('created_at', [$monthStart, $monthEnd])->sum('total_harga');
                $salesData['labels'][] = $label;
                $salesData['data'][] = (int) $sum;
            }
        } elseif ($chartFilter === '3_months') {
            // Group by Week (12 minggu terakhir)
            for ($i = 11; $i >= 0; $i--) {
                $weekStart = now()->subWeeks($i)->startOfWeek();
                $weekEnd = now()->subWeeks($i)->endOfWeek();
                $label = 'Minggu ' . now()->subWeeks($i)->format('W (' . now()->subWeeks($i)->startOfWeek()->format('d/m') . ')');
                $sum = Transaksi::whereBetween('created_at', [$weekStart, $weekEnd])->sum('total_harga');
                $salesData['labels'][] = $label;
                $salesData['data'][] = (int) $sum;
            }
        } elseif ($chartFilter === '1_month') {
            // Harian (30 hari terakhir)
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $label = now()->subDays($i)->translatedFormat('d M');
                $sum = Transaksi::whereDate('created_at', $date)->sum('total_harga');
                $salesData['labels'][] = $label;
                $salesData['data'][] = (int) $sum;
            }
        } else {
            // Default: 7 hari terakhir
            $chartFilter = '7_days';
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $label = now()->subDays($i)->translatedFormat('d M');
                $sum = Transaksi::whereDate('created_at', $date)->sum('total_harga');
                $salesData['labels'][] = $label;
                $salesData['data'][] = (int) $sum;
            }
        }

        return view('dashboard.index', compact(
            'totalPendapatan',
            'totalTransaksi',
            'totalBarang',
            'totalKategori',
            'kinerjaKasir',
            'transaksiTerbaru',
            'kategoriSummary',
            'salesData',
            'chartFilter',
            'persentasePerubahan',
            'totalStokMenipis'
        ));
    }
}
