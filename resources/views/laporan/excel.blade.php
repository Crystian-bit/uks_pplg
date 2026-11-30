<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="font-weight: bold; font-size: 14px; background-color: #D91E2A; color: #FFFFFF;">
                LAPORAN KUNJUNGAN & PEMBERIAN OBAT UKS SMK TELKOM
            </th>
        </tr>
        <tr style="font-weight: bold; background-color: #FFF1F2;">
            <th>No</th>
            <th>Tanggal Kunjungan</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Keluhan</th>
            <th>Obat Diberikan</th>
            <th>Jumlah Obat</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kunjungan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                <td>{{ $item->siswa->nama }}</td>
                <td>{{ $item->siswa->kelas }}</td>
                <td>{{ $item->keluhan }}</td>
                <td>{{ $item->obat->nama_obat }}</td>
                <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
            </tr>
        @endforeach
    </tbody>
</table>