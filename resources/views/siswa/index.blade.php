@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Data Siswa</h5>
        <a href="{{ route('siswa.create') }}" class="btn btn-danger btn-sm">+ Tambah Siswa</a>
    </div>
    <div class="card-body">
        <!-- Form Pencarian & Filter -->
        <form method="GET" action="{{ route('siswa.index') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau no HP..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="kelas" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $k)
                        <option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki" @selected(request('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(request('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-accent w-100">Filter</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-soft">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No HP</th>
                        <th width="16%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $siswa->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td>
                                <a href="{{ route('siswa.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('siswa.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $siswa->links() }}
    </div>
</div>
@endsection