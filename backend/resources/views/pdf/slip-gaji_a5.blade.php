<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Slip Gaji Guru</title>

    <style>
    @page {
        size: A5 portrait;
        margin: 5mm 5mm 5mm 5mm;
    }

    * {
        box-sizing: border-box;
    }

    html,
    body {
        margin: 0;
        padding: 0;
        font-family: DejaVu Sans, sans-serif;
        color: #000;
        background: #fff;
    }

    body {
        font-size: 6.5px;
        line-height: 1.05;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    /* =====================================================
               HEADER / KOP
            ===================================================== */

    .header {
        width: 100%;
        margin-bottom: 2px;
    }

    .header img {
        width: 100%;
        height: auto;
        display: block;
    }

    .double-line {
        width: 100%;
        border-top: 1.5px solid #000;
        border-bottom: 0.5px solid #000;
        height: 2px;
        margin-bottom: 3px;
    }

    /* =====================================================
               JUDUL
            ===================================================== */

    .document-title {
        text-align: center;
        font-size: 10px;
        font-weight: bold;
        margin-bottom: 3px;
    }

    /* =====================================================
               INFORMASI GURU
               2 KOLOM
            ===================================================== */

    .info-table {
        width: 100%;
        margin-bottom: 4px;
    }

    .info-table td {
        padding: 1px 1px;
        vertical-align: top;
        font-size: 6.5px;
    }

    .info-label {
        width: 50px;
        font-weight: normal;
    }

    .info-separator {
        width: 5px;
        text-align: center;
    }

    .info-left {
        width: 50%;
    }

    .info-right {
        width: 50%;
    }

    /* =====================================================
               TABEL GAJI
            ===================================================== */

    .salary {
        width: 100%;
        border-collapse: collapse;
    }

    .salary th,
    .salary td {
        border: 0.5px solid #000;
    }

    .salary th {
        height: 14px;
        padding: 2px;
        text-align: center;
        font-size: 6px;
        font-weight: bold;
    }

    .salary td {
        padding: 1.5px 2px;
        height: 13px;
        font-size: 6px;
        vertical-align: middle;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* Lebar kolom */
    .col-desc {
        width: 35%;
    }

    .col-nominal {
        width: 15%;
    }

    /* Header section */
    .section-title td {
        background: #eeeeee;
        text-align: center;
        font-weight: bold;
        font-size: 6.5px;
        height: 14px;
        padding: 2px;
    }

    /* Nominal rata kanan */
    .nominal {
        text-align: right;
        white-space: nowrap;
        font-size: 5.8px !important;
    }

    /* Keterangan */
    .description {
        text-align: left;
    }

    /* Baris kosong */
    .empty-row td {
        height: 13px;
    }

    /* Total tiap bagian */
    .total-row td {
        font-weight: bold;
        height: 15px;
        padding: 2px;
        font-size: 6px;
    }

    /* =====================================================
               RINGKASAN
            ===================================================== */

    .summary-title td {
        background: #eeeeee;
        text-align: center;
        font-weight: bold;
        font-size: 6.5px;
        height: 14px;
        padding: 2px;
    }

    .summary-row td {
        height: 14px;
        padding: 2px;
        font-size: 6px;
    }

    .summary-label {
        text-align: left;
    }

    .summary-value {
        text-align: right;
        font-weight: normal;
        white-space: nowrap;
        font-size: 5.8px !important;
    }

    .net-row td {
        font-size: 7px;
        font-weight: bold;
        height: 17px;
        padding: 2px;
    }

    /* =====================================================
               STATUS
            ===================================================== */

    .status-row td {
        height: 14px;
        padding: 2px;
        font-size: 6px;
    }

    .status-label {
        font-weight: bold;
    }

    .status-value {
        text-align: right;
        font-weight: bold;
        text-transform: uppercase;
    }

    /* =====================================================
               TANDA TANGAN
            ===================================================== */

    .signature {
        width: 100%;
        margin-top: 7px;
        border-collapse: collapse;
    }

    .signature td {
        width: 50%;
        text-align: center;
        vertical-align: top;
        border: none !important;
        font-size: 6.5px;
    }

    .signature-space {
        height: 25px;
    }

    .signature-name {
        font-weight: bold;
        margin-top: 1px;
    }

    /* =====================================================
               FOOTER
            ===================================================== */

    .footer {
        text-align: center;
        font-size: 5.5px;
        margin-top: 4px;
        line-height: 1.1;
    }

    /* =====================================================
               PRINT
            ===================================================== */

    @media print {

        html,
        body {
            width: 148mm;
            min-height: 210mm;
        }

        body {
            margin: 0;
        }

        .salary {
            page-break-inside: avoid;
        }

        .signature {
            page-break-inside: avoid;
        }
    }
    </style>
</head>

<body>

    <!-- =====================================================
         KOP SURAT
    ===================================================== -->

    <div class="header">
        <img src="{{ public_path('/img/kopsurat rumah cerdas.png') }}" alt="Kop Surat">
    </div>

    <div class="double-line"></div>


    <!-- =====================================================
         JUDUL
    ===================================================== -->

    <div class="document-title">
        SLIP GAJI GURU
    </div>


    <!-- =====================================================
         INFORMASI GURU
    ===================================================== -->

    <table class="info-table">

        <tr>

            <!-- KIRI -->
            <td class="info-left">

                <table>

                    <tr>
                        <td class="info-label">
                            Nama Guru
                        </td>

                        <td class="info-separator">
                            :
                        </td>

                        <td>
                            {{ $slip->dataDiri->nama_guru ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">
                            Jabatan
                        </td>

                        <td class="info-separator">
                            :
                        </td>

                        <td>
                            {{ $slip->dataDiri->jenis_guru ?? '-' }}
                        </td>
                    </tr>

                </table>

            </td>


            <!-- KANAN -->
            <td class="info-right">

                <table>

                    <tr>

                        <td class="info-label">
                            Bulan
                        </td>

                        <td class="info-separator">
                            :
                        </td>

                        <td>
                            {{
                                \Carbon\Carbon::create()
                                    ->month($slip->bulan)
                                    ->translatedFormat('F')
                            }}
                        </td>

                    </tr>


                    <tr>

                        <td class="info-label">
                            Tahun
                        </td>

                        <td class="info-separator">
                            :
                        </td>

                        <td>
                            {{ $slip->tahun }}
                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>


    <!-- =====================================================
         TABEL UTAMA
    ===================================================== -->

    <table class="salary">

        <colgroup>
            <col class="col-desc">
            <col class="col-nominal">
            <col class="col-desc">
            <col class="col-nominal">
        </colgroup>


        <thead>

            <tr>
                <th>KETERANGAN</th>
                <th>NOMINAL</th>
                <th>KETERANGAN</th>
                <th>NOMINAL</th>
            </tr>

        </thead>


        <tbody>

            <!-- =================================================
                 GAJI POKOK + TUNJANGAN
            ================================================== -->

            <tr class="section-title">

                <td colspan="2">
                    GAJI POKOK
                </td>

                <td colspan="2">
                    TUNJANGAN
                </td>

            </tr>


            <!-- Gaji Pokok -->

            <tr>

                <td class="description">

                    Gaji Pokok

                    @if(($slip->gaji_pokok_jumlah ?? 0) > 0)
                    ({{ $slip->gaji_pokok_jumlah }} × Rp {{ number_format($slip->gaji_pokok_nominal, 0, ',', '.') }})
                    @endif

                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->gaji_pokok_total ?? 0, 0, ',', '.') }}
                </td>


                <td class="description">
                    Uang Makan
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->uang_makan ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Gaji Pokok Malam -->

            <tr>

                <td class="description">
                    Gaji Pokok Malam
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->gaji_pokok_malam ?? 0, 0, ',', '.') }}
                </td>


                <td class="description">
                    Uang Makan Malam
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->uang_makan_malam ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Gaji Mengaji -->

            <tr>

                <td class="description">
                    Gaji Mengaji
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->gaji_mengaji ?? 0, 0, ',', '.') }}
                </td>


                <td class="description">
                    Uang Transport + Tunjangan Guru
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->uang_transport_tunjangan ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Ganti Guru -->

            <tr>

                <td class="description">

                    Ganti Guru

                    @if(($slip->ganti_guru_jumlah ?? 0) > 0)
                    ({{ $slip->ganti_guru_jumlah }} × Rp {{ number_format($slip->ganti_guru_nominal, 0, ',', '.') }})
                    @endif

                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->ganti_guru_total ?? 0, 0, ',', '.') }}
                </td>


                <td class="description">

                    Pembuatan Soal Kelas 6

                    @if(($slip->pembuatan_soal_kelas_6_jumlah ?? 0) > 0)
                    ({{ $slip->pembuatan_soal_kelas_6_jumlah }} × Rp
                    {{ number_format($slip->pembuatan_soal_kelas_6_nominal, 0, ',', '.') }})
                    @endif

                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->pembuatan_soal_kelas_6_total ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Soal 1-5 -->

            <tr>

                <td></td>
                <td></td>

                <td class="description">

                    Pembuatan Soal Kelas 1-5

                    @if(($slip->pembuatan_soal_kelas_1_5_jumlah ?? 0) > 0)
                    ({{ $slip->pembuatan_soal_kelas_1_5_jumlah }} × Rp
                    {{ number_format($slip->pembuatan_soal_kelas_1_5_nominal, 0, ',', '.') }})
                    @endif

                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->pembuatan_soal_kelas_1_5_total ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Tambahan Anak -->

            <tr>

                <td></td>
                <td></td>

                <td class="description">

                    Tambahan Anak

                    @if(($slip->tambahan_anak_jumlah ?? 0) > 0)
                    ({{ $slip->tambahan_anak_jumlah }} × Rp
                    {{ number_format($slip->tambahan_anak_nominal, 0, ',', '.') }})
                    @endif

                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->tambahan_anak_total ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Tunjangan Lain -->

            <tr>

                <td></td>
                <td></td>

                <td class="description">
                    Tunjangan Lain
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->tunjangan_lain ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- Honor Rapat -->

            <tr>

                <td></td>
                <td></td>

                <td class="description">
                    Honor Rapat
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->honor_rapat ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- TOTAL GAJI POKOK + TUNJANGAN -->

            <tr class="total-row">

                <td>
                    TOTAL GAJI POKOK
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->total_gaji_pokok ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    TOTAL TUNJANGAN
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->total_gaji_tunjangan ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- =================================================
                 PENDAPATAN LAIN + POTONGAN
            ================================================== -->
            <tr class="section-title">
                <td colspan="2">PENDAPATAN LAIN</td>
                <td colspan="2">POTONGAN</td>
            </tr>

            <!-- Pendapatan Lain 1 / Izin -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_1_keterangan ?: 'Pendapatan Lain 1' }}
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->pendapatan_lain_1_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Izin
                    ({{ $slip->izin_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->izin_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->izin_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Lain 2 / Mengaji Umi -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_2_keterangan ?: 'Pendapatan Lain 2' }}
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->pendapatan_lain_2_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Mengaji Umi
                    ({{ $slip->mengaji_umi_jumlah ?? 0 }} ×
                    Rp {{ number_format($slip->mengaji_umi_nominal ?? 0, 0, ',', '.') }})
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->mengaji_umi_total ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Lain 3 / Taawun -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_3_keterangan ?: 'Pendapatan Lain 3' }}
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->pendapatan_lain_3_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    Taawun
                    @if(!empty($slip->taawun_keterangan))
                    - {{ $slip->taawun_keterangan }}
                    @endif
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->taawun_nominal ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Pendapatan Lain 4 / Transport Tunjangan Izin -->
            <tr>
                <td>
                    {{ $slip->pendapatan_lain_4_keterangan ?: 'Pendapatan Lain 4' }}
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->pendapatan_lain_4_nominal ?? 0, 0, ',', '.') }}
                </td>

                <td class="description">
                    Transport Tunjangan Izin
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->transport_tunjangan_izin ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Potongan Lain -->

            <tr>

                <td></td>
                <td></td>

                <td class="description">
                    {{ $slip->potongan_lain_keterangan ?: 'Potongan Lain' }}
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->potongan_lain_nominal ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- TOTAL -->

            <tr class="total-row">

                <td>
                    TOTAL PENDAPATAN LAIN
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->total_pendapatan_lain ?? 0, 0, ',', '.') }}
                </td>

                <td>
                    TOTAL POTONGAN
                </td>

                <td class="nominal">
                    Rp {{ number_format($slip->total_potongan ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- =================================================
                 RINGKASAN PENGHASILAN
            ================================================== -->

            <tr class="summary-title">

                <td colspan="4">
                    RINGKASAN PENGHASILAN
                </td>

            </tr>


            <tr class="summary-row">

                <td colspan="3">
                    Total Gaji Pokok
                </td>

                <td class="summary-value">
                    Rp {{ number_format($slip->total_gaji_pokok ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <tr class="summary-row">

                <td colspan="3">
                    Total Tunjangan
                </td>

                <td class="summary-value">
                    Rp {{ number_format($slip->total_gaji_tunjangan ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <tr class="summary-row">

                <td colspan="3">
                    Total Pendapatan Lain
                </td>

                <td class="summary-value">
                    Rp {{ number_format($slip->total_pendapatan_lain ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <tr class="summary-row">

                <td colspan="3">
                    Total Potongan
                </td>

                <td class="summary-value">
                    Rp {{ number_format($slip->total_potongan ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- GAJI BERSIH -->

            <tr class="net-row">

                <td colspan="3">
                    GAJI BERSIH
                </td>

                <td class="summary-value">
                    Rp {{ number_format($slip->gaji_bersih ?? 0, 0, ',', '.') }}
                </td>

            </tr>


            <!-- STATUS -->

            <tr class="status-row">

                <td colspan="3" class="status-label">
                    STATUS SLIP
                </td>

                <td class="status-value">
                    {{ $slip->status ?? '-' }}
                </td>

            </tr>

        </tbody>

    </table>


    <!-- =====================================================
         TANDA TANGAN
    ===================================================== -->

    <table class="signature">

        <tr>

            <td>

                <b>Penerima</b>

                <div class="signature-space"></div>

                <div>
                    (................................)
                </div>

            </td>


            <td>

                Bojonegoro, ............................

                <br>

                <b>Direktur</b>

                <div class="signature-space"></div>

                <div class="signature-name">
                    Vivin Nita Oktavia, S.Pd.
                </div>

            </td>

        </tr>

    </table>


    <!-- =====================================================
         FOOTER
    ===================================================== -->

    <div class="footer">

        Dokumen ini dicetak otomatis oleh sistem Rumah Cerdas.

        <br>

        Dicetak pada:
        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

    </div>

</body>

</html>
