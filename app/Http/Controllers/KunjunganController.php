<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $daftarObat = Obat::orderBy('nama_obat')->get();

        $kunjungan = Kunjungan::with(['siswa', 'obat'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('keluhan', 'like', '%' . $request->search . '%')
                        ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', '%' . $request->search . '%'));
                });
            })
            ->when($request->filled('obat_id'), fn ($q) => $q->where('obat_id', $request->obat_id))
            ->when($request->filled('tanggal_dari'), fn ($q) => $q->whereDate('tanggal_kunjungan', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn ($q) => $q->whereDate('tanggal_kunjungan', '<=', $request->tanggal_sampai))
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('kunjungan', 'daftarObat'));
    }

    public function create(): View
    {
        $siswa = Siswa::orderBy('nama')->get();
        $obat = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswa', 'obat'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($validated['obat_id']);

        if ($obat->jumlah_stok < $validated['jumlah_obat']) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_obat' => "Stok {$obat->nama_obat} tidak mencukupi (tersedia: {$obat->jumlah_stok} {$obat->satuan})."]);
        }

        DB::transaction(function () use ($validated, $obat) {
            Kunjungan::create($validated);
            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dicatat dan stok obat diperbarui.');
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $siswa = Siswa::orderBy('nama')->get();
        $obat = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswa', 'obat'));
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        $obatBaru = Obat::findOrFail($validated['obat_id']);

        $stokTersedia = $obatBaru->jumlah_stok;
        if ((int) $validated['obat_id'] === $kunjungan->obat_id) {
            $stokTersedia += $kunjungan->jumlah_obat;
        }

        if ($stokTersedia < $validated['jumlah_obat']) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_obat' => "Stok {$obatBaru->nama_obat} tidak mencukupi (maksimal: {$stokTersedia} {$obatBaru->satuan})."]);
        }

        DB::transaction(function () use ($validated, $kunjungan) {
            Obat::where('id', $kunjungan->obat_id)
                ->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $kunjungan->update($validated);

            Obat::where('id', $validated['obat_id'])
                ->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($kunjungan) {
            Obat::where('id', $kunjungan->obat_id)
                ->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat dikembalikan.');
    }
}