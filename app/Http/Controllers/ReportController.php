<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Report;
use App\Models\MasterPegawai;
use App\Models\MasterBarang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $pegawai = MasterPegawai::orderBy('nama', 'asc')->get();
        $barang = MasterBarang::orderBy('nama_barang', 'asc')->get();
        return view('report', compact('pegawai', 'barang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemohon' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'unit_kerja' => 'required|string|max:255',
            'nama_barang' => 'required|string|max:255',
            'jenis_perbaikan' => 'required|string|max:255',
            'lokasi_ruang' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('reports', 'public');
            $validated['foto'] = $path;
        }

        $validated['tanggal_laporan'] = now()->toDateString();
        $report = Report::create($validated);

        return redirect()->route('lapor.success', $report)->with('success', 'Laporan Anda telah berhasil dikirim!');
    }

    public function laporSuccess(Report $report)
    {
        return view('lapor-success', compact('report'));
    }

    public function downloadBlankoPublic(Report $report)
    {
        return $this->exportBlanko($report);
    }

    public function adminDashboard(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $year = $request->query('year', date('Y'));

        $reports = Report::whereYear('tanggal_laporan', $year)->get();
        $totalAduan = $reports->count();
        $laporanSelesai = $reports->where('status', 'Selesai')->count();
        $laporanMenunggu = $reports->where('status', 'Menunggu')->count();
        $laporanDiproses = $reports->where('status', 'Diproses')->count();

        $chartData = array_fill(0, 12, 0);
        foreach ($reports as $report) {
            // Gunakan tanggal_laporan agar real sesuai data yang diinput (backdate aman)
            $date = \Carbon\Carbon::parse($report->tanggal_laporan);
            $monthIndex = (int) $date->format('n') - 1;
            $chartData[$monthIndex]++;
        }

        return view('admin.dashboard', compact('totalAduan', 'laporanSelesai', 'laporanMenunggu', 'laporanDiproses', 'chartData', 'year'));
    }

    public function adminReports(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $search = $request->query('search');
        $status = $request->query('status');

        $perPage = $request->query('per_page', 10);
        $reports = Report::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('lokasi_ruang', 'like', "%{$search}%")
                    ->orWhere('jenis_perbaikan', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.reports', compact('reports'));
    }

    public function export(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Report::query();
        if ($startDate)
            $query->whereDate('tanggal_laporan', '>=', $startDate);
        if ($endDate)
            $query->whereDate('tanggal_laporan', '<=', $endDate);
        $reports = $query->orderBy('id', 'asc')->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Laporan');

        // ── Title row ──────────────────────────────────────────
        $sheet->mergeCells('A1:O1');
        $sheet->setCellValue('A1', 'DATA LAPORAN KERUSAKAN FASILITAS - SIPFI DPUPR JAWA TENGAH');
        $titleStyle = [
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '00427C']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        ];
        $sheet->getStyle('A1:O1')->applyFromArray($titleStyle);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // ── Subtitle row ────────────────────────────────────────
        $sheet->mergeCells('A2:O2');
        $period = ($startDate && $endDate)
            ? 'PERIODE: ' . \Carbon\Carbon::parse($startDate)->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($endDate)->format('d/m/Y')
            : 'SELURUH DATA LAPORAN';
        $sheet->setCellValue('A2', $period);
        $sheet->getStyle('A2:O2')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '00427C']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E8F0FE']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ]);

        // ── Column headers (row 3) ──────────────────────────────
        $headers = [
            'NO',
            'TANGGAL LAPOR',
            'NAMA PEMOHON',
            'NIP',
            'UNIT KERJA',
            'NAMA BARANG',
            'JENIS PERBAIKAN',
            'LOKASI / RUANG',
            'KETERANGAN',
            'STATUS',
            'KET. STATUS',
            'TGL PROSES',
            'TGL SELESAI',
            'FOTO SEBELUM',
            'FOTO SESUDAH'
        ];
        $cols = range('A', 'O');
        foreach ($headers as $i => $header) {
            $sheet->setCellValue($cols[$i] . '3', $header);
        }
        $sheet->getStyle('A3:O3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1F2D3D']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FCD34D']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '000000']]],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(25);

        // ── Data rows ────────────────────────────────────────────
        foreach ($reports as $i => $report) {
            $row = $i + 4;
            $bg = ($i % 2 === 0) ? 'FFFFFF' : 'F9FAFB';

            $sheet->setCellValue('A' . $row, $i + 1);
            $sheet->setCellValue('B' . $row, $report->tanggal_laporan ? \Carbon\Carbon::parse($report->tanggal_laporan)->format('d/m/Y') : '-');
            $sheet->setCellValue('C' . $row, $report->nama_pemohon);
            // Set NIP as string to avoid scientific notation
            $sheet->setCellValueExplicit('D' . $row, $report->nip, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('E' . $row, $report->unit_kerja);
            $sheet->setCellValue('F' . $row, $report->nama_barang);
            $sheet->setCellValue('G' . $row, $report->jenis_perbaikan);
            $sheet->setCellValue('H' . $row, $report->lokasi_ruang);
            $sheet->setCellValue('I' . $row, $report->keterangan ?? '-');
            $sheet->setCellValue('J' . $row, $report->status ?? 'Menunggu');
            $sheet->setCellValue('K' . $row, $report->keterangan_status ?? '-');
            $sheet->setCellValue('L' . $row, $report->tanggal_proses ? \Carbon\Carbon::parse($report->tanggal_proses)->format('d/m/Y') : '-');
            $sheet->setCellValue('M' . $row, $report->tanggal_selesai ? \Carbon\Carbon::parse($report->tanggal_selesai)->format('d/m/Y') : '-');

            // ── Insert Images ──
            $photoCols = ['N' => $report->foto, 'O' => $report->foto_after];
            foreach ($photoCols as $col => $path) {
                if ($path && \Storage::disk('public')->exists($path)) {
                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('Foto');
                    $drawing->setDescription('Foto Laporan');
                    $drawing->setPath(storage_path('app/public/' . $path));
                    $drawing->setHeight(60);
                    $drawing->setCoordinates($col . $row);
                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue($col . $row, '-');
                }
            }

            // Status colouring
            $statusColor = match ($report->status) {
                'Selesai' => '22C55E',
                'Diproses' => '3B82F6',
                'Selesai-Belum Terealisasi' => 'D97706',
                default => '9CA3AF',
            };
            $sheet->getStyle('J' . $row)->getFont()->getColor()->setARGB('FF' . $statusColor);
            $sheet->getStyle('J' . $row)->getFont()->setBold(true);

            $sheet->getStyle('A' . $row . ':O' . $row)->applyFromArray([
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']]],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(55);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('L' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('M' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('N' . $row . ':O' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

        // ── Column widths ─────────────────────────────────────────
        $widths = [
            'A' => 5,
            'B' => 16,
            'C' => 25,
            'D' => 22,
            'E' => 25,
            'F' => 22,
            'G' => 22,
            'H' => 20,
            'I' => 35,
            'J' => 12,
            'K' => 30, // Keterangan Status
            'L' => 14,
            'M' => 14,
            'N' => 18,
            'O' => 18
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // Freeze panes below header
        $sheet->freezePane('A4');

        // ── Output ────────────────────────────────────────────────
        $filename = 'Export_SIPFI_' . ($startDate ? $startDate . '_sd_' . $endDate : 'Semua') . '.xlsx';

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function exportBlanko(Report $report)
    {
        $filename = "Blanko_" . $report->nama_barang . "_" . date('Ymd_His') . ".pdf";

        $yangMengetahui = \App\Models\MasterPegawai::where('unit_kerja', 'like', '%KEPALA SUB BAGIAN UMUM%')
            ->first();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.export-blanko', compact('report', 'yangMengetahui'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream($filename);
    }

    public function showReport(Report $report)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        return view('admin.report-detail', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai,Selesai-Belum Terealisasi',
            'tanggal_proses' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'foto_after' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'keterangan_status' => 'nullable|string',
        ]);

        if ($request->hasFile('foto_after')) {
            if ($report->foto_after) {
                Storage::disk('public')->delete($report->foto_after);
            }
            $path = $request->file('foto_after')->store('reports/after', 'public');
            $validated['foto_after'] = $path;
        }

        $report->update($validated);

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    public function destroy(Report $report)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        if ($report->foto) {
            Storage::disk('public')->delete($report->foto);
        }
        if ($report->foto_after) {
            Storage::disk('public')->delete($report->foto_after);
        }

        $report->delete();

        return redirect('/admin/reports')->with('success', 'Laporan berhasil dihapus.');
    }
}
