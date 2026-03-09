<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Blanko Laporan</title>
    <style>
        @page {
            margin: 2.5cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.3;
        }

        .header {
            font-weight: bold;
            font-size: 12pt;
            text-transform: uppercase;
        }

        .title-text {
            margin-top: 30px;
            margin-bottom: 5px;
            font-size: 11pt;
            text-transform: uppercase;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table.data-table th,
        table.data-table td {
            border: 2px solid black;
            padding: 8px;
            text-align: center;
            vertical-align: top;
            font-size: 11pt;
        }

        table.data-table th {
            font-weight: bold;
        }

        .data-table td {
            height: 80px;
            /* Force minimum height for data row */
        }

        .signatures {
            width: 100%;
            margin-top: 20px;
        }

        .signatures td {
            text-align: center;
            vertical-align: top;
            width: 50%;
        }

        .sign-date {
            text-align: center;
            margin-bottom: 10px;
        }

        .sign-space {
            height: 80px;
        }

        .bold-underline {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="header">
        DINAS PEKERJAAN UMUM DAN PENATAAN RUANG<br>
        PROVINSI JAWA TENGAH<br>
        JL. Madukoro Blok AA-BB<br>
        Telp : (024) 7608368<br>
        Semarang
    </div>

    <div class="title-text">
        PEMELIHARAAN PERALATAN / SARANA PRASARAN KANTOR
    </div>

    <table class="data-table">
        <tr>
            <th style="width: 25%;">NAMA BARANG</th>
            <th style="width: 25%;">JENIS<br>PERBAIKAN</th>
            <th style="width: 25%;">LOKASI / RUANG</th>
            <th style="width: 25%;">KETERANGAN</th>
        </tr>
        <tr>
            <td>{{ $report->nama_barang }}</td>
            <td>{{ $report->jenis_perbaikan }}</td>
            <td>{{ $report->lokasi_ruang }}</td>
            <td>{{ $report->keterangan ?? 'Baru' }}</td>
        </tr>
    </table>

    <table class="signatures">
        <tr>
            <td>
                <div class="sign-date" style="visibility: hidden;">placeholder</div>
                Pemohon<br>
                {{ $report->unit_kerja }}
            </td>
            <td>
                <div class="sign-date">Semarang,
                    {{ \Carbon\Carbon::parse($report->tanggal_laporan)->locale('id')->translatedFormat('j F Y') }}
                </div>
                Mengetahui<br>
                KA SUBAG UMUM DAN KEPEGAWAIAN
            </td>
        </tr>
        <tr>
            <td class="sign-space"></td>
            <td class="sign-space"></td>
        </tr>
        <tr>
            <td>
                <span class="bold-underline">{{ strtoupper($report->nama_pemohon) }}</span><br>
                NIP. {{ $report->nip }}
            </td>
            <td>
                <span
                    class="bold-underline">{{ strtoupper($yangMengetahui->nama ?? 'TANTRI SWASINING, SP., M.Eng.') }}</span><br>
                NIP. {{ $yangMengetahui->nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>

</html>