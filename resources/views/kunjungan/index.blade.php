@extends('layouts.app')

@section('title', 'Riwayat Kunjungan UKS')
@section('page-title', 'Riwayat Kunjungan Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Riwayat Kunjungan Siswa ke UKS</h5>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-danger btn-sm">+ Catat Kunjungan</a>
    </div>
    <div class="card-body">
        <!-- Form Pencarian & Filter -->
        <form method="GET" action="{{ route('kunjungan.index') }}" class="row g-2 mb-4">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari siswa / keluhan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="obat_id" class="form-select">
                    <option value="">Semua Obat</option>
                    @foreach($daftarObat as $o)
                        <option value="{{ $o->id }}" @selected(request('obat_id') == $o->id)>{{ $o->nama_obat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}" title="Dari tanggal">
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}" title="Sampai tanggal">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-accent w-100">Filter</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-soft">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Keluhan</th>
                        <th>Obat Diberikan</th>
                        <th>Jumlah</th>
                        <th width="16%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungan as $item)
                        <tr>
                            <td>{{ $kunjungan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                            <td class="fw-semibold">{{ $item->siswa->nama }}</td>
                            <td>{{ $item->siswa->kelas }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->obat->nama_obat }}</td>
                            <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                            <td>
                                <a href="{{ route('kunjungan.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('kunjungan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kunjungan ini? Stok obat akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Data kunjungan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $kunjungan->links() }}
    </div>
</div>
@endsection