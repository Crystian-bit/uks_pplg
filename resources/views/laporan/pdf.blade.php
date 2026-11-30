<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; border-bottom: 3px solid #D91E2A; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #D91E2A; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #D91E2A; color: #ffffff; padding: 8px; text-align: left; font-size: 11px; }
        td { border: 1px solid #cbd5e1; padding: 7px 8px; }
        tr:nth-child(even) { background-color: #f8fafc; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KUNJUNGAN & PEMBERIAN OBAT UKS</h2>
        <p>Unit Kesehatan Sekolah (UKS) • SMK Telkom Banjarbaru</p>
        @if($tanggalDari || $tanggalSampai)
            <p>Periode: {{ $tanggalDari ?? 'Awal' }} s/d {{ $tanggalSampai ?? 'Sekarang' }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="20%">Nama Siswa</th>
                <th width="12%">Kelas</th>
                <th width="23%">Keluhan</th>
                <th width="16%">Obat Diberikan</th>
                <th width="12%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kunjungan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                    <td>{{ $item->siswa->nama }}</td>
                    <td>{{ $item->siswa->kelas }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat->nama_obat }}</td>
                    <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>