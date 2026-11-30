@extends('layouts.app')

@section('title', 'Edit Kunjungan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Edit Data Kunjungan UKS</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Siswa</label>
                    <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" @selected(old('siswa_id', $kunjungan->siswa_id) == $s->id)>
                                {{ $s->nama }} ({{ $s->kelas }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan->format('Y-m-d')) }}" required>
                    @error('tanggal_kunjungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Obat yang Diberikan</label>
                    <select name="obat_id" class="form-select @error('obat_id') is-invalid @enderror" required>
                        @foreach ($obat as $o)
                            <option value="{{ $o->id }}" @selected(old('obat_id', $kunjungan->obat_id) == $o->id)>
                                {{ $o->nama_obat }} (Stok: {{ $o->jumlah_stok }} {{ $o->satuan }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah Obat</label>
                    <input type="number" name="jumlah_obat" min="1" class="form-control @error('jumlah_obat') is-invalid @enderror" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" required>
                    @error('jumlah_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">Update</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection