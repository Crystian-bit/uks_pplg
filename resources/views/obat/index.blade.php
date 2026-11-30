@extends('layouts.app')

@section('title', 'Data Obat & P3K')
@section('page-title', 'Data Obat & Perlengkapan P3K')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Data Obat & Perlengkapan P3K</h5>
        <a href="{{ route('obat.create') }}" class="btn btn-danger btn-sm">+ Tambah Obat</a>
    </div>
    <div class="card-body">
        <!-- Form Pencarian & Filter -->
        <form method="GET" action="{{ route('obat.index') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama obat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($daftarKategori as $kat)
                        <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status_stok" class="form-select">
                    <option value="">Semua Status Stok</option>
                    <option value="aman" @selected(request('status_stok') === 'aman')>Stok Aman (> 10)</option>
                    <option value="menipis" @selected(request('status_stok') === 'menipis')>Stok Menipis (≤ 10)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-accent w-100">Filter</button>
                <a href="{{ route('obat.index') }}" class="btn btn-soft">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Foto</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Kadaluarsa</th>
                        <th width="16%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obat as $item)
                        <tr>
                            <td>{{ $obat->firstItem() + $loop->index }}</td>
                            <td class="text-center">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_obat }}" class="rounded-3 border" style="width: 48px; height: 48px; object-fit: cover;">
                                @else
                                    <div class="rounded-3 bg-light border d-inline-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px;">
                                        <i class="bi bi-capsule"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama_obat }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                <span class="badge {{ $item->jumlah_stok <= 10 ? 'bg-danger' : 'bg-success' }}">
                                    {{ $item->jumlah_stok }} {{ $item->satuan }}
                                </span>
                            </td>
                            <td>{{ $item->tanggal_kadaluarsa->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('obat.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('obat.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data obat tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $obat->links() }}
    </div>
</div>
@endsection