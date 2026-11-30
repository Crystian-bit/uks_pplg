@extends('layouts.app')

@section('title', 'Edit Obat')
@section('page-title', 'Edit Data Obat')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0 fw-bold">Edit Data Obat</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Obat / Perlengkapan</label>
                    <input type="text" name="nama_obat" class="form-control @error('nama_obat') is-invalid @enderror" value="{{ old('nama_obat', $obat->nama_obat) }}" required>
                    @error('nama_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $obat->kategori) }}" required>
                    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" min="0" class="form-control @error('jumlah_stok') is-invalid @enderror" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" required>
                    @error('jumlah_stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror" value="{{ old('satuan', $obat->satuan) }}" required>
                    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Kadaluarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa->format('Y-m-d')) }}" required>
                    @error('tanggal_kadaluarsa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Ganti Foto Obat (Kosongkan jika tidak ingin mengubah)</label>
                @if($obat->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" class="rounded-3 border" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">Update</button>
                <a href="{{ route('obat.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection