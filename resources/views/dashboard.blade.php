@extends('layouts.app')

@section('title', 'Dashboard Statistik — SI UKS')
@section('page-title', 'Dashboard Statistik UKS')

@section('content')
<div class="row g-4">
    <!-- KOLOM TENGAH (UTAMA) -->
    <div class="col-xl-8">
        <!-- Kartu Sapaan -->
       <!-- Pada Kartu Sapaan -->
<h3 class="fw-bold mb-1" style="letter-spacing: -0.3px;">Halo, {{ auth()->user()->name }}</h3>
<p class="text-muted mb-3" style="font-size: 0.9rem;">
    Ringkasan kunjungan siswa dan persediaan obat UKS hari ini.
</p>
<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('kunjungan.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i> Catat Kunjungan
    </a>
    <a href="{{ route('laporan.index') }}" class="btn btn-soft">
        <i class="bi bi-file-earmark-pdf-fill me-1 text-danger"></i> Rekap Laporan
    </a>
    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
    <div class="avatar-box lg">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
    <div>
        <div class="fw-bold" style="font-size: 0.95rem;">{{ auth()->user()->name }}</div>
        <div class="text-muted" style="font-size: 0.78rem;">
            {{ auth()->user()->isAdmin() ? 'Admin UKS' : 'Petugas UKS' }}
        </div>
    </div>
</div>
</div>
        </div>

        <!-- 3 Kartu Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="dash-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold" style="font-size: 0.84rem;">Kunjungan Hari Ini</span>
                        <i class="bi bi-three-dots text-muted"></i>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon red">
                            <i class="bi bi-clipboard2-check-fill"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $kunjunganHariIni }}</div>
                            <div class="stat-sub">Bulan ini: {{ $kunjunganBulanIni }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dash-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold" style="font-size: 0.84rem;">Total Kunjungan</span>
                        <i class="bi bi-three-dots text-muted"></i>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon teal">
                            <i class="bi bi-activity"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $totalKunjungan }}</div>
                            <div class="stat-sub">{{ $totalSiswa }} siswa terdaftar</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dash-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold" style="font-size: 0.84rem;">Obat & P3K</span>
                        <i class="bi bi-three-dots text-muted"></i>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon red">
                            <i class="bi bi-capsule"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $totalObat }}</div>
                            <div class="stat-sub">
                                @if($stokMenipis > 0)
                                    <span class="text-danger fw-semibold">{{ $stokMenipis }} stok menipis</span>
                                @else
                                    Semua stok aman
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Kartu Grafik & Obat Sering Digunakan -->
        <div class="row g-3">
            <!-- Grafik Donat Kategori Obat -->
            <div class="col-md-6">
                <div class="dash-card d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Kategori Obat & P3K</h6>
                        <span class="pill-tag">{{ $totalObat }} item</span>
                    </div>

                    @php
                        $chartColors = ['#D91E2A', '#00A896', '#1E293B', '#F43F5E', '#0D9488'];
                        $totalKategoriItem = max(1, $kategoriObat->sum('total'));
                        $circumference = 339.29;
                        $offset = 0;
                    @endphp

                    <div class="d-flex align-items-center justify-content-between gap-3 my-auto py-2">
                        <div class="position-relative" style="width: 145px; height: 145px; flex-shrink: 0;">
                            <svg width="145" height="145" viewBox="0 0 140 140">
                                <circle cx="70" cy="70" r="54" fill="none" stroke="#F1F5F9" stroke-width="18" />
                                @foreach($kategoriObat as $idx => $kat)
                                    @php
                                        $slice = ($kat->total / $totalKategoriItem) * $circumference;
                                        $color = $chartColors[$idx % count($chartColors)];
                                    @endphp
                                    <circle cx="70" cy="70" r="54"
                                            fill="none"
                                            stroke="{{ $color }}"
                                            stroke-width="18"
                                            stroke-dasharray="{{ $slice }} {{ $circumference }}"
                                            stroke-dashoffset="-{{ $offset }}"
                                            transform="rotate(-90 70 70)" />
                                    @php $offset += $slice; @endphp
                                @endforeach
                            </svg>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                <div class="fw-bold fs-4 lh-1">{{ $kategoriObat->count() }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">Jenis</small>
                            </div>
                        </div>

                        <div class="flex-grow-1">
                            @forelse($kategoriObat as $idx => $kat)
                                @php $color = $chartColors[$idx % count($chartColors)]; @endphp
                                <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.82rem;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="width: 9px; height: 9px; border-radius: 50%; background: {{ $color }}; display: inline-block;"></span>
                                        <span class="text-muted fw-medium">{{ $kat->kategori }}</span>
                                    </div>
                                    <span class="fw-bold">{{ $kat->total }}</span>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">Belum ada data obat.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Obat Sering Digunakan -->
            <div class="col-md-6">
                <div class="dash-card d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">Obat Sering Digunakan</h6>
                            <span class="pill-tag">Top 3</span>
                        </div>

                        @php
                            $barColors = ['#D91E2A', '#00A896', '#334155'];
                        @endphp

                        @forelse($obatSeringDigunakan as $idx => $obatItem)
                            @php
                                $dipakai = (int) ($obatItem->kunjungan_sum_jumlah_obat ?? 0);
                                $persen = ($dipakai / $maxPemakaian) * 100;
                                $barColor = $barColors[$idx % count($barColors)];
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1" style="font-size: 0.83rem;">
                                    <span class="fw-semibold">{{ $obatItem->nama_obat }}</span>
                                    <span class="fw-bold">{{ $dipakai }} {{ $obatItem->satuan }}</span>
                                </div>
                                <div class="progress-uks">
                                    <div class="progress-uks-bar" style="width: {{ $persen }}%; background-color: {{ $barColor }};"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small">Belum ada pemakaian obat.</p>
                        @endforelse
                    </div>

                    <a href="{{ route('obat.index') }}" class="btn btn-soft w-100 mt-2">
                        Kelola Stok Obat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN (PROFIL & KALENDER) -->
    <div class="col-xl-4">
        <div class="d-flex flex-column gap-4 h-100">
            <!-- Kartu Profil Petugas -->
            <div class="dash-card" style="height: auto;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Profil Petugas</h6>
                    <a href="{{ route('siswa.index') }}" class="text-decoration-none fw-bold" style="font-size: 0.8rem; color: var(--uks-accent);">
                        Kelola
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                    <div class="avatar-box lg">AD</div>
                    <div>
                        <div class="fw-bold" style="font-size: 0.95rem;">Administrator UKS</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Admin UKS</div>
                    </div>
                </div>

                <div class="row text-center pt-3">
                    <div class="col-4 border-end">
                        <div class="text-muted" style="font-size: 0.72rem;">Data Siswa</div>
                        <div class="fw-bold fs-6 mt-1">{{ $totalSiswa }}</div>
                    </div>
                    <div class="col-4 border-end">
                        <div class="text-muted" style="font-size: 0.72rem;">Jenis Obat</div>
                        <div class="fw-bold fs-6 mt-1">{{ $totalObat }}</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted" style="font-size: 0.72rem;">Hari Ini</div>
                        <div class="fw-bold fs-6 mt-1" style="color: var(--uks-red);">{{ $kunjunganHariIni }}</div>
                    </div>
                </div>
            </div>

            <!-- Kartu Kalender UKS & Kunjungan Terbaru -->
            <div class="dash-card flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        Kalender UKS <span id="liveClock" style="color: var(--uks-red);">{{ $now->format('H:i:s') }}</span>
                    </h6>
                    <span class="text-muted fw-semibold" style="font-size: 0.78rem;">{{ $now->translatedFormat('F Y') }}</span>
                </div>

                <!-- 7 Hari Minggu Ini -->
                <div class="row g-1 pb-3 border-bottom">
                    @foreach($kalenderMingguIni as $hari)
                        <div class="col">
                            <div class="cal-day {{ $hari['isToday'] ? 'active' : '' }}">
                                <div class="day-name">{{ $hari['hari'] }}</div>
                                <div class="day-num">{{ $hari['tanggal'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Header Riwayat Terbaru -->
                <div class="d-flex justify-content-between align-items-center my-3">
                    <span class="text-muted fw-semibold" style="font-size: 0.78rem;">
                        {{ $now->translatedFormat('d F Y') }} • Terbaru
                    </span>
                    <a href="{{ route('kunjungan.index') }}" class="text-decoration-none fw-bold" style="font-size: 0.78rem; color: var(--uks-accent);">
                        Lihat Semua
                    </a>
                </div>

                <!-- Daftar Kunjungan Terbaru -->
                <div class="d-flex flex-column gap-3">
                    @forelse($kunjunganTerbaru as $item)
                        <div class="d-flex align-items-start gap-3">
                            <span class="text-muted fw-semibold" style="font-size: 0.76rem; min-width: 38px;">
                                {{ $item->created_at ? $item->created_at->timezone('Asia/Makassar')->format('H:i') : $item->tanggal_kunjungan->format('d/m') }}
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-bold" style="font-size: 0.85rem; line-height: 1.25;">{{ $item->siswa->nama }}</div>
                                <div class="text-muted" style="font-size: 0.76rem;">
                                    {{ $item->obat->nama_obat }} ({{ $item->jumlah_obat }} {{ $item->obat->satuan }})
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada kunjungan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateClockWITA() {
        const now = new Date();
        const timeStr = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now).replace(/\./g, ':');

        const dateStr = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        }).format(now);

        const clockEl = document.getElementById('liveClock');
        const dateTimeEl = document.getElementById('liveDateTime');
        if (clockEl) clockEl.textContent = timeStr;
        if (dateTimeEl) dateTimeEl.textContent = `${dateStr}, ${timeStr} WITA`;
    }
    setInterval(updateClockWITA, 1000);
</script>
@endpush