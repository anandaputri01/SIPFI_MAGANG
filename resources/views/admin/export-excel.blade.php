<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Export Laporan</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: sans-serif;
        }

        th,
        td {
            border: 1px solid #000000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #fce7aa;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }

        .title {
            font-size: 16pt;
            font-weight: bold;
            text-align: center;
            background-color: #00427c;
            color: #ffffff;
            padding: 15px;
        }

        .subtitle {
            font-size: 12pt;
            text-align: center;
            font-weight: bold;
            background-color: #e5e7eb;
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-uppercase {
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <th colspan="12" class="title">DATA LAPORAN KERUSAKAN FASILITAS - SIPFI DPUPR JAWA TENGAH</th>
        </tr>
        <tr>
            <th colspan="12" class="subtitle">
                @if($startDate && $endDate)
                    PERIODE: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d
                    {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
                @else
                    SELURUH DATA LAPORAN
                @endif
            </th>
        </tr>
        <tr>
            <th colspan="12"></th> <!-- Spacing -->
        </tr>
        <tr>
            <th style="width: 50px;">ID</th>
            <th style="width: 120px;">TGL LAPORAN</th>
            <th style="width: 180px;">NAMA PEMOHON</th>
            <th style="width: 150px;">NIP</th>
            <th style="width: 180px;">UNIT KERJA</th>
            <th style="width: 150px;">NAMA BARANG</th>
            <th style="width: 180px;">JENIS PERBAIKAN</th>
            <th style="width: 150px;">LOKASI / RUANG</th>
            <th style="width: 250px;">KETERANGAN</th>
            <th style="width: 100px;">STATUS</th>
            <th style="width: 120px;">TGL PROSES</th>
            <th style="width: 120px;">TGL SELESAI</th>
        </tr>
        @foreach($reports as $report)
            <tr>
                <td class="text-center">{{ $report->id }}</td>
                <td class="text-center">{{ $report->tanggal_laporan }}</td>
                <td class="text-uppercase">{{ $report->nama_pemohon }}</td>
                <td>{{ (string) $report->nip }}</td>
                <td class="text-uppercase">{{ $report->unit_kerja }}</td>
                <td class="text-uppercase">{{ $report->nama_barang }}</td>
                <td class="text-uppercase">{{ $report->jenis_perbaikan }}</td>
                <td class="text-uppercase">{{ $report->lokasi_ruang }}</td>
                <td>{{ $report->keterangan }}</td>
                <td class="text-center text-uppercase"><b>{{ $report->status }}</b></td>
                <td class="text-center">{{ $report->tanggal_proses ?? '-' }}</td>
                <td class="text-center">{{ $report->tanggal_selesai ?? '-' }}</td>
            </tr>
        @endforeach
    </table>
</body>

</html>