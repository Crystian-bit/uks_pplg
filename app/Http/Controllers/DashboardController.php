<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now('Asia/Makassar');

        // Statistik Utama
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', $now->toDateString())->count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', $now->month)
            ->whereYear('tanggal_kunjungan', $now->year)
            ->count();
        $totalKunjungan = Kunjungan::count();
        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $stokMenipis = Obat::where('jumlah_stok', '<=', 10)->count();

        // Data Grafik Kategori Obat
        $kategoriObat = Obat::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        // Top 3 Obat Sering Digunakan
        $obatSeringDigunakan = Obat::withSum('kunjungan', 'jumlah_obat')
            ->orderByDesc('kunjungan_sum_jumlah_obat')
            ->take(3)
            ->get();

        $maxPemakaian = max(1, (int) $obatSeringDigunakan->max('kunjungan_sum_jumlah_obat'));

        // Kunjungan Terbaru (Panel Kanan)
        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->take(4)
            ->get();

        // Kalender Mingguan (Minggu - Sabtu)
        $startOfWeek = $now->copy()->startOfWeek(Carbon::SUNDAY);
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $kalenderMingguIni = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $kalenderMingguIni[] = [
                'hari' => $namaHari[$i],
                'tanggal' => $date->format('j'),
                'isToday' => $date->isSameDay($now),
            ];
        }

        return view('dashboard', compact(
            'now',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'totalKunjungan',
            'totalSiswa',
            'totalObat',
            'stokMenipis',
            'kategoriObat',
            'obatSeringDigunakan',
            'maxPemakaian',
            'kunjunganTerbaru',
            'kalenderMingguIni'
        ));
    }
}