<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $gaji->dataDiri->nama_guru ?? 'Guru' }}</title>
    <style>
    @page {
        margin: 20mm;
    }

    body {
        font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
        font-size: 12px;
        margin: 0;
        padding: 0;
        position: relative;
    }

    /* Watermark */
    /* .watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0.5;
        z-index: -1;
    } */

    /* .watermark img {
        width: 500px;
    } */

    /* Header */
    .header {
        text-align: center;
        margin-bottom: 10px;
    }

    .header h2 {
        margin: 0;
        padding: 0;
        font-size: 18px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .header p {
        margin: 2px 0;
        font-size: 12px;
    }

    hr {
        border: 1px solid #000;
        margin: 10px 0;
    }

    /* Tabel identitas */
    .info {
        width: 100%;
        margin-bottom: 15px;
    }

    .info td {
        border: none;
        padding: 3px 0;
    }

    /* Tabel utama */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
    }

    table th,
    table td {
        padding: 6px 8px;
        text-align: left;
        font-size: 12px;
    }

    table.data {
        border: 1px solid #000;
        margin-bottom: 15px;
    }

    table.data th,
    table.data td {
        border: 1px solid #000;
    }

    .title {
        background-color: yellow;
        font-weight: bold;
        text-align: center;
    }

    .right {
        text-align: right;
    }

    .total {
        font-weight: bold;
        background: #f9f9f9;
    }

    /* Tanda tangan */
    .ttd {
        margin-top: 40px;
        width: 100%;
    }

    .ttd td {
        border: none;
        text-align: center;
        padding-top: 40px;
    }

    /* Footer selalu di bawah */
    .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        text-align: center;
        font-size: 10px;
        border-top: 1px solid #000;
        padding-top: 5px;
        background-color: #fff;
    }
    </style>
</head>

<body>
    <!-- <div class="watermark">
        <img src="{{ public_path('logo.png') }}" alt="Logo">
    </div> -->
    <!-- Header -->
    <div class="header">
        <h2>SLIP GAJI GURU</h2>
        <p>Absensi</p>
        <p>Periode: {{ \Carbon\Carbon::parse($gaji->tanggal_awal)->translatedFormat('d F Y') }} -
            {{ \Carbon\Carbon::parse($gaji->tanggal_ahir)->translatedFormat('d F Y') }}</p>
    </div>

    <hr>

    <!-- Identitas Guru -->
    <table class="info">
        <tr>
            <td><strong>Nama Guru</strong></td>
            <td>: {{ $gaji->dataDiri->nama_guru ?? '-' }}</td>
            <td style="text-align:right;">
                Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <td><strong>Tingkatan Guru</strong></td>
            <td>: {{ $gaji->dataDiri->jenis_guru ?? '-' }}</td>
            <!-- <td style="text-align:right;">
                Tanggal Gajian :
                {{ \Carbon\Carbon::parse($gaji->tanggal_awal)->translatedFormat('d F Y') }}
                –
                {{ \Carbon\Carbon::parse($gaji->tanggal_akhir)->translatedFormat('d F Y') }}
            </td> -->
        </tr>
    </table>

    <!-- Detail Gaji -->
    <table class="data">
        <thead>
            <tr class="title">
                <th>Pendapatan</th>
                <th>Satuan</th>
                <th>Nominal Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4"><b>GAJI ABSENSI</b></td>
            </tr>
            <tr>
                <td colspan="3" class="right"><b>TOTAL GAJI ABSENSI</b></td>
                <td class="right"><b>{{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</b></td>
            </tr>

            <tr>
                <td colspan="4"><b>GAJI TAMBAHAN</b></td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td>
                    {{ $gaji->tunjangan_guru == 0 ? 0 : 1 }}
                </td>
                <td class="right">{{ number_format($gaji->uang_tunjangan, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->tunjangan_guru, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Mengaji</td>
                <td>Tetap</td>
                <td class="right">{{ number_format($gaji->mengaji, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->mengaji, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Manajemen</td>
                <td>Tetap</td>
                <td class="right">{{ number_format($gaji->manajemen, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->manajemen, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Rapat</td>
                <td>Tetap</td>
                <td class="right">{{ number_format($gaji->rapat, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->rapat, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Soal Kelas 1–5</td>
                <td>{{ $gaji->jumlah_1_5 }}</td>
                <td class="right">{{ number_format($gaji->uang_soal_15, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->jumlah_1_5 * $gaji->uang_soal_15, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Soal Kelas 6</td>
                <td>{{ $gaji->jumlah_6 }}</td>
                <td class="right">{{ number_format($gaji->uang_soal_6, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->jumlah_6 * $gaji->uang_soal_6, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tambahan Anak</td>
                <td>{{ 'jumlah anak: ' . $gaji->jumlah_anak . ' x ' . $gaji->pertemuan . ' kali pertemuan' }}</td>
                <td class="right">{{ number_format($gaji->uang_anak, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->total_ta, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Jam Malam</td>
                <td>{{ 'jumlah kehadiran: ' . $gaji->jam_malam_satuan . ' Pertemuan' . ($gaji->jam_malam_satuan == 12 ? ' (Full)' : '') }}
                </td>
                </td>
                <td class="right">{{ number_format($gaji->uang_jam_malam_satuan, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->total_jam_malam, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Tambahan Lain</td>
                <td>{{ 'Tambahan Lain (Tidak Tetap)' }}
                </td>
                <td class="right">{{ number_format($gaji->gaji_tambahan_lain, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gaji->gaji_tambahan_lain, 0, ',', '.') }}
                </td>
            </tr>

            <tr class="total">
                <td colspan="3" class="right">TOTAL GAJI TAMBAHAN</td>
                <td class="right"><b>{{ number_format($gaji->gaji_tambahan, 0, ',', '.') }}</b></td>
            </tr>
            <tr class="total">
                <td colspan="3" class="right">TOTAL GAJI BERSIH</td>
                <td class="right"><b>{{ number_format($gaji->gaji_bersih, 0, ',', '.') }}</b></td>
            </tr>
        </tbody>
    </table>

    <!-- Tanda tangan -->
    <table class="ttd">
        <tr>
            <td>Mengetahui,<br><br><br><br>(__________________)</td>
            <td>Penerima,<br><br><br><br>(__________________)</td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        &copy; {{ date('Y') }} Rumah Cerdas - Slip gaji ini dicetak secara otomatis oleh sistem.
    </div>
</body>

</html>