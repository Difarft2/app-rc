@php
$jenjangOptions = [
'TK' => 'TK',
'SD' => 'Pendampingan SD',
'SMP' => 'SMP',
'calistung' => 'Calistung',
'english-kidz' => 'English Kidz',
'jari-cerdas' => 'Jari-Jari Cerdas',
'baca-cepat' => 'Baca Cepat 32 Jam (Roudhoh)',
'mengaji' => 'Mengaji',
'informatika' => 'Informatika',
];
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
    * {
        box-sizing: border-box;
    }

    @page {
        margin: 8px 18px 15px 18px;
    }

    body {
        margin: 0;
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        color: #333;
        line-height: 1.5;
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

    .document-title {
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .double-line {
        width: 100%;
        border-top: 3px solid #000;
        border-bottom: 1px solid #000;
        height: 3px;
        margin-bottom: 15px;
    }


    /* =====================
                SECTION
        ====================== */

    .section {
        margin-top: 15px;
        border: 1px solid #dcdcdc;
    }

    .section-title {
        background: #eceff5;
        padding: 7px 10px;
        font-size: 11px;
        font-weight: bold;
        color: #234a84;
        text-transform: uppercase;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 8px 12px;
        border-bottom: 1px solid #eeeeee;
        vertical-align: top;
    }

    .label {
        width: 28%;
        font-weight: bold;
        background: #fafafa;
    }

    .value {
        width: 72%;
    }


    /* =====================
                FOOTER
        ====================== */

    .footer {
        margin-top: 18px;
        padding-top: 8px;
        border-top: 1px solid #dddddd;
        text-align: center;
        font-size: 9px;
        color: #777777;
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

    <!-- GARIS HITAM -->
    <div class="double-line"></div>

    <!-- JUDUL -->
    <div class="document-title">
        FORMULIR DATA DIRI SISWA
    </div>

    <!-- =====================
                DATA SISWA
    ====================== -->

    <div class="section">

        <div class="section-title">
            DATA SISWA
        </div>

        <table>

            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="value">{{ $siswa->nama_lengkap }}</td>
            </tr>

            <tr>
                <td class="label">Nama Panggilan</td>
                <td>{{ $siswa->nama_panggilan }}</td>
            </tr>

            <tr>
                <td class="label">Lokasi Belajar</td>
                <td>

                    @if($siswa->nama_unit == 'gedung_1')

                    Gedung 1 <br>
                    Jl. Kapten Martono No.11 Klangon Bojonegoro

                    @elseif($siswa->nama_unit == 'gedung_2')

                    Gedung 2 <br>
                    Jl. Ade Irma Suryani Perum GPA Blok 4 No.7 Klangon Bojonegoro

                    @else

                    -

                    @endif

                </td>
            </tr>

            <tr>
                <td class="label">Program</td>

                <td>

                    @php
                    $jenjang = is_array($siswa->jenjang)
                    ? $siswa->jenjang
                    : [$siswa->jenjang];

                    $jenjangText = collect($jenjang)
                    ->map(fn($item) => $jenjangOptions[$item] ?? $item)
                    ->implode(', ');
                    @endphp

                    {{ $jenjangText ?: '-' }}

                </td>
            </tr>

            <tr>
                <td class="label">Kelas</td>
                <td>{{ $siswa->kelas }}</td>
            </tr>

            <tr>
                <td class="label">Usia</td>
                <td>{{ $siswa->usia }} Tahun</td>
            </tr>

            <tr>
                <td class="label">Alamat</td>
                <td>{{ $siswa->alamat }}</td>
            </tr>

            <tr>
                <td class="label">Telepon</td>
                <td>{{ $siswa->telepon }}</td>
            </tr>

            <tr>
                <td class="label">Sekolah</td>
                <td>{{ $siswa->sekolah }}</td>
            </tr>

            <tr>
                <td class="label">Anak Ke</td>
                <td>{{ $siswa->anak_ke }}</td>
            </tr>

            <tr>
                <td class="label">Tahun Ajaran</td>
                <td>{{ $siswa->tahunAjaran->tahun ?? '-' }}</td>
            </tr>

        </table>

    </div>



    <!-- =====================
              DATA ORANG TUA
    ====================== -->

    <div class="section">

        <div class="section-title">
            DATA ORANG TUA
        </div>

        <table>

            <tr>
                <td class="label">Nama Ayah</td>
                <td>{{ $siswa->nama_ayah }}</td>
            </tr>

            <tr>
                <td class="label">Pekerjaan Ayah</td>
                <td>{{ $siswa->pekerjaan_ayah }}</td>
            </tr>

            <tr>
                <td class="label">Nama Ibu</td>
                <td>{{ $siswa->nama_ibu }}</td>
            </tr>

            <tr>
                <td class="label">Pekerjaan Ibu</td>
                <td>{{ $siswa->pekerjaan_ibu }}</td>
            </tr>

        </table>

    </div>



    <!-- =====================
            INFORMASI TAMBAHAN
    ====================== -->

    <div class="section">

        <div class="section-title">
            INFORMASI TAMBAHAN
        </div>

        <table>

            <tr>
                <td class="label">
                    Kursus yang Pernah Diikuti
                </td>

                <td>
                    {{ $siswa->kursus_yang_pernah_diikuti ?: '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">
                    Kesulitan Belajar Anak
                </td>

                <td>
                    {{ $siswa->kesulitan_belajar_anak ?: '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">
                    Gaya Belajar Anak
                </td>

                <td>
                    {{ $siswa->gaya_belajar_anak ?: '-' }}
                </td>
            </tr>

        </table>

    </div>



    <!-- =====================
                  FOOTER
    ====================== -->

    <div class="footer">

        Dokumen ini dibuat secara otomatis oleh Sistem
        Rumah Cerdas Bojonegoro.

        <br>

        Dicetak pada
        {{ now()->translatedFormat('d F Y H:i') }}

    </div>

</body>

</html>
