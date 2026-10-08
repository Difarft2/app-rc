<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Slip Gaji Guru</title>

    <style>
    * {
        font-family: DejaVu Sans, sans-serif;
        color: #000;
    }

    @page {
        margin: 8px 18px 15px 18px;
    }

    body {
        font-size: 11px;
        margin: 0;
    }

    h2,
    h3,
    h4,
    p {
        margin: 0;
    }

    /* =====================
           HEADER
        ====================== */

    .header {
        width: 100%;
        margin-bottom: 8px;
    }

    .header img {
        width: 100%;
        height: auto;
        display: block;
    }

    .double-line {
        width: 100%;
        border-top: 3px solid #000;
        border-bottom: 1px solid #000;
        height: 3px;
        margin-bottom: 12px;
    }

    .document-title {
        text-align: center;
        font-size: 17px;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    /* =====================
           INFORMASI
        ====================== */

    .info {
        width: 100%;
        margin-bottom: 12px;
    }

    .info td {
        padding: 2px 0;
        vertical-align: top;
    }

    .info td:first-child {
        width: 120px;
    }

    .info td:nth-child(2) {
        width: 10px;
    }

    /* =====================
           TABLE GAJI
        ====================== */

    .salary {
        width: 100%;
        border-collapse: collapse;
    }

    .salary th {
        border: 1px solid #000;
        padding: 5px;
        text-align: center;
        font-size: 10px;
    }

    .salary td {
        border: 1px solid #000;
        padding: 4px 5px;
        font-size: 10px;
        vertical-align: middle;
    }

    .salary .section td {
        font-weight: bold;
        text-align: center;
        background: #eeeeee;
    }

    .salary .subtotal td {
        font-weight: bold;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .total {
        font-weight: bold;
        font-size: 11px;
    }

    .grand-total td {
        font-weight: bold;
        font-size: 12px;
    }

    /* =====================
           SIGNATURE
        ====================== */

    .signature {
        margin-top: 35px;
        width: 100%;
        border-collapse: collapse;
    }

    .signature td {
        width: 50%;
        text-align: center;
        vertical-align: top;
        border: none;
    }

    .signature-box {
        height: 60px;
    }

    .signature-name {
        margin-top: 5px;
    }

    /* =====================
           FOOTER
        ====================== */

    .footer {
        margin-top: 20px;
        text-align: center;
        font-size: 9px;
        line-height: 1.5;
    }
    </style>
</head>

<body>

    <!-- =====================
         KOP SURAT
    ====================== -->

    <div class="header">
        <img src="{{ public_path('/img/kopsurat rumah cerdas.png') }}" alt="Kop Surat">
    </div>

    <div class="double-line"></div>

    <div class="document-title">
        SLIP GAJI GURU
    </div>

    <!-- =====================
         INFORMASI SLIP
    ====================== -->

    <table class="info">
        <tr>
            <td>Nama Guru</td>
            <td>:</td>
            <td>{{ $slip->dataDiri->nama_guru ?? '-' }}</td>
        </tr>

        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $slip->dataDiri->jenis_guru ?? '-' }}</td>
        </tr>

        <tr>
            <td>Bulan</td>
            <td>:</td>
            <td>
                {{ \Carbon\Carbon::create()->month($slip->bulan)->translatedFormat('F') }}
            </td>
        </tr>

        <tr>
            <td>Tahun</td>
            <td>:</td>
            <td>{{ $slip->tahun }}</td>
        </tr>
    </table>

    <!-- =====================
         TABEL SLIP
    ====================== -->

    <table class="salary">

        <thead>
            <tr>
                <th width="35%">KETERANGAN</th>
                <th width="15%">NOMINAL</th>
                <th width="35%">KETERANGAN</th>
                <th width="15%">NOMINAL</th>
            </tr>
        </thead>

        <tbody>

            <!-- =================================================
         GAJI POKOK & TUNJANGAN
    ================================================== -->

            <tr class="section">
                <td colspan="2">GAJI POKOK</td>
                <td colspan="2">TUNJANGAN</td>
            </tr>

            <!-- Gaji Pokok / Uang Makan -->
            <tr>
                <td>
                    Gaji Pokok
                    ({{ $slip->gaji_pokok_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->gaji_pokok_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->gaji_pokok_total ?? 0, 0, ',', '.') }}
                </td>

                <td>Uang Makan</td>

                <td class="text-right">
                    Rp {{ number_format($slip->uang_makan ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Gaji Pokok Malam / Uang Makan Malam -->
            <tr>
                <td>Gaji Pokok Malam</td>

                <td class="text-right">
                    Rp {{ number_format($slip->gaji_pokok_malam ?? 0, 0, ',', '.') }}
                </td>

                <td>Uang Makan Malam</td>

                <td class="text-right">
                    Rp {{ number_format($slip->uang_makan_malam ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Gaji Mengaji / Transport -->
            <tr>
                <td>Gaji Mengaji</td>

                <td class="text-right">
                    Rp {{ number_format($slip->gaji_mengaji ?? 0, 0, ',', '.') }}
                </td>

                <td>Uang Transport + Tunjangan Guru</td>

                <td class="text-right">
                    Rp {{ number_format($slip->uang_transport_tunjangan ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Ganti Guru / Soal Kelas 6 -->
            <tr>
                <td>
                    Ganti Guru
                    ({{ $slip->ganti_guru_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->ganti_guru_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->ganti_guru_total ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Pembuatan Soal Kelas 6
                    ({{ $slip->pembuatan_soal_kelas_6_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->pembuatan_soal_kelas_6_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->pembuatan_soal_kelas_6_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Kosong / Soal Kelas 1-5 -->
            <tr>
                <td></td>
                <td></td>

                <td>
                    Pembuatan Soal Kelas 1-5
                    ({{ $slip->pembuatan_soal_kelas_1_5_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->pembuatan_soal_kelas_1_5_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->pembuatan_soal_kelas_1_5_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Kosong / Tambahan Anak -->
            <tr>
                <td></td>
                <td></td>

                <td>
                    Tambahan Anak
                    ({{ $slip->tambahan_anak_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->tambahan_anak_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->tambahan_anak_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Kosong / Tunjangan Lain -->
            <tr>
                <td></td>
                <td></td>

                <td>Tunjangan Lain</td>

                <td class="text-right">
                    Rp {{ number_format($slip->tunjangan_lain ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Kosong / Honor Rapat -->
            <tr>
                <td></td>
                <td></td>

                <td>Honor Rapat</td>

                <td class="text-right">
                    Rp {{ number_format($slip->honor_rapat ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Total Gaji / Tunjangan -->
            <tr class="subtotal">
                <td>TOTAL GAJI POKOK</td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_gaji_pokok ?? 0, 0, ',', '.') }}
                </td>

                <td>TOTAL TUNJANGAN</td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_gaji_tunjangan ?? 0, 0, ',', '.') }}
                </td>
            </tr>


            <!-- =================================================
         PENDAPATAN LAIN & POTONGAN
    ================================================== -->

            <tr class="section">
                <td colspan="2">PENDAPATAN LAIN</td>
                <td colspan="2">POTONGAN</td>
            </tr>

            <!-- Pendapatan Lain 1 / Izin -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_1_keterangan ?: 'Pendapatan Lain 1' }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->pendapatan_lain_1_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Izin
                    ({{ $slip->izin_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->izin_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->izin_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Lain 2 / Mengaji Umi -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_2_keterangan ?: 'Pendapatan Lain 2' }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->pendapatan_lain_2_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Mengaji Umi
                    ({{ $slip->mengaji_umi_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->mengaji_umi_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->mengaji_umi_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Lain 3 / Taawun -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_3_keterangan ?: 'Pendapatan Lain 3' }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->pendapatan_lain_3_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Taawun
                    @if(!empty($slip->taawun_keterangan))
                    - {{ $slip->taawun_keterangan }}
                    @endif
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->taawun_nominal ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Lain 4 / Transport Tunjangan Izin -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_4_keterangan ?: 'Pendapatan Lain 4' }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->pendapatan_lain_4_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>Transport Tunjangan Izin</td>

                <td class="text-right">
                    Rp {{ number_format($slip->transport_tunjangan_izin ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Kosong / Potongan Lain -->
            <tr>
                <td></td>
                <td></td>

                <td>
                    {{ $slip->potongan_lain_keterangan ?: 'Potongan Lain' }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->potongan_lain_nominal ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Total Pendapatan / Potongan -->
            <tr class="subtotal">
                <td>TOTAL PENDAPATAN LAIN</td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_pendapatan_lain ?? 0, 0, ',', '.') }}
                </td>

                <td>TOTAL POTONGAN</td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_potongan ?? 0, 0, ',', '.') }}
                </td>
            </tr>


            <!-- =================================================
         RINGKASAN
    ================================================== -->

            <tr class="section">
                <td colspan="4">
                    RINGKASAN PENGHASILAN
                </td>
            </tr>

            <tr>
                <td colspan="3">
                    Total Gaji Pokok
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_gaji_pokok ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td colspan="3">
                    Total Tunjangan
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_gaji_tunjangan ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td colspan="3">
                    Total Pendapatan Lain
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_pendapatan_lain ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td colspan="3">
                    Total Potongan
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->total_potongan ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <tr class="grand-total">
                <td colspan="3">
                    GAJI BERSIH
                </td>

                <td class="text-right">
                    Rp {{ number_format($slip->gaji_bersih ?? 0, 0, ',', '.') }}
                </td>
            </tr>

        </tbody>

    </table>


    <!-- =====================
         TANDA TANGAN
    ====================== -->

    <table class="signature">

        <tr>

            <td>
                <b>Penerima</b>

                <div class="signature-box"></div>

                <div class="signature-name">
                    (........................................)
                </div>
            </td>

            <td>
                Bojonegoro, ............................

                <br><br>

                <b>Direktur</b>

                <div class="signature-box"></div>

                <div class="signature-name">
                    <b>Vivin Nita Oktavia, S.Pd.</b>
                </div>
            </td>

        </tr>

    </table>


    <!-- =====================
         FOOTER
    ====================== -->

    <div class="footer">

        Dokumen ini dicetak otomatis oleh sistem Rumah Cerdas.

        <br>

        Dicetak pada:
        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

    </div>

</body>

</html>
