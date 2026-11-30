<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private function getFilteredData(Request $request)
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->when($request->filled('tanggal_dari'), fn ($q) => $q->whereDate('tanggal_kunjungan', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn ($q) => $q->whereDate('tanggal_kunjungan', '<=', $request->tanggal_sampai))
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();
    }

    public function index(Request $request): View
    {
        $kunjungan = $this->getFilteredData($request);
        return view('laporan.index', compact('kunjungan'));
    }

    public function exportPdf(Request $request): Response
    {
        $kunjungan = $this->getFilteredData($request);
        $tanggalDari = $request->tanggal_dari;
        $tanggalSampai = $request->tanggal_sampai;

        $pdf = Pdf::loadView('laporan.pdf', compact('kunjungan', 'tanggalDari', 'tanggalSampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request): Response
    {
        $kunjungan = $this->getFilteredData($request);
        $tanggalDari = $request->tanggal_dari;
        $tanggalSampai = $request->tanggal_sampai;

        return response()
            ->view('laporan.excel', compact('kunjungan', 'tanggalDari', 'tanggalSampai'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="laporan-kunjungan-uks-' . date('Y-m-d') . '.xls"');
    }
}