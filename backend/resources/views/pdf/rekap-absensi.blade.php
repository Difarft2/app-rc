<!DOCTYPE html>
<html>

<head>
    <style>
    body {
        font-family: Arial;
        font-size: 11px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
    }

    th {
        background: #f0f0f0;
    }

    .header {
        width: 100%;
        margin-bottom: 8px;
    }

    .header img {
        width: 100%;
        height: auto;
        display: block;
    }

    .document-title {
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .document-subtitle {
        text-align: center;
        font-size: 12px;
        margin-top: 3px;
        margin-bottom: 10px;
    }

    .double-line {
        width: 100%;
        border-top: 3px solid #000;
        border-bottom: 1px solid #000;
        height: 3px;
        margin-bottom: 15px;
    }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('/img/kopsurat rumah cerdas.png') }}" alt="Kop Surat">
    </div>

    <div class="double-line"></div>

    <h3 align="center">REKAP ABSENSI GURU</h3>

    <p align="center">
        Tanggal : {{ \Carbon\Carbon::parse($today)->format('d F Y') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Urutan Sesi</th>
                <th>Jam Mulai Sesi</th>
                <th>Jam Absen</th>
                <th>Status Absen</th>
                <th>Lokasi Absen</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>

                <td>
                    {{ $row->dataDiri->nama_guru ?? '-' }}
                </td>

                <td>
                    {{ $row->sesi?->urutan_sesi ?? '-' }}
                </td>

                <td>
                    {{ $row->sesi?->jam_mulai
                        ? \Carbon\Carbon::parse($row->sesi->jam_mulai)->format('H:i')
                        : '-' }}
                </td>

                <td>
                    {{ $row->waktu_absen
                        ? \Carbon\Carbon::parse($row->waktu_absen)->format('H:i')
                        : '-' }}
                </td>

                <td>
                    {{ $row->status_absen }}
                </td>

                <td>
                    {{ $row->lokasi_absen }}
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="7">
                    Belum ada data absensi hari ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>