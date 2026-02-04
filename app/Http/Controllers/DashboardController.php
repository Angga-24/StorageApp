<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Barang;
use App\Models\barang_masuk;
use Illuminate\Http\Request;
use App\Models\barang_keluar;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboardUser()
    {
        $userId = Auth::id();

        // totals
        $totalMasukTrans = barang_masuk::where('created_by', $userId)->count();
        $totalKeluarTrans = barang_keluar::where('created_by', $userId)->count();

        // total jumlah unit yang user input via masuk (sum jumlah)
        $totalJumlahMasuk = (int) barang_masuk::where('created_by', $userId)->sum('jumlah');

        // recent entries (5 most recent)
        $recentMasuk = barang_masuk::with('barang')
            ->where('created_by', $userId)
            ->latest()
            ->take(5)
            ->get();

        $recentKeluar = barang_keluar::with('barang')
            ->where('created_by', $userId)
            ->latest()
            ->take(5)
            ->get();

        // prepare 7-day chart data (labels + counts per day)
        $days = collect();
        $masukCounts = [];
        $keluarCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $label = $day->format('d M'); // e.g. 01 Feb
            $days->push($label);

            $mCount = barang_masuk::where('created_by', $userId)
                ->whereDate('tanggal_masuk', $day)
                ->count();
            $kCount = barang_keluar::where('created_by', $userId)
                ->whereDate('tanggal_keluar', $day)
                ->count();

            $masukCounts[] = $mCount;
            $keluarCounts[] = $kCount;
        }

        return view('dashboard-user', [
            'menu' => 'dashboardUser',
            'totalMasukTrans' => $totalMasukTrans,
            'totalKeluarTrans' => $totalKeluarTrans,
            'totalJumlahMasuk' => $totalJumlahMasuk,
            'recentMasuk' => $recentMasuk,
            'recentKeluar' => $recentKeluar,
            'chartLabels' => $days->toArray(),
            'chartMasuk' => $masukCounts,
            'chartKeluar' => $keluarCounts,
        ]);
    }
    
    public function dashboardAdmin(){
         $today = Carbon::today();

        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');

        $barangMasukToday = barang_masuk::whereDate('tanggal_masuk', $today)->count();
        $barangKeluarToday = barang_keluar::whereDate('tanggal_keluar', $today)->count();

        $barangBaik = Barang::where('kondisi', 'baik')->count();
        $barangRusak = Barang::where('kondisi', 'rusak')->count();

        $barangTerbaru = Barang::latest()->take(5)->get();

        return view('dashboard-admin', [
            'menu' => 'dashboard',
            'totalBarang' => $totalBarang,
            'totalStok' => $totalStok,
            'barangMasukToday' => $barangMasukToday,
            'barangKeluarToday' => $barangKeluarToday,
            'barangBaik' => $barangBaik,
            'barangRusak' => $barangRusak,
            'barangTerbaru' => $barangTerbaru,
        ]);
    }
}
