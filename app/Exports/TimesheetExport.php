<?php

namespace App\Exports;

use App\Models\Karyawan;
use App\Models\Absensi;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TimesheetExport
{
    protected $tanggalMulai;
    protected $tanggalSelesai;

    public function __construct($tanggalMulai, $tanggalSelesai)
    {
        $this->tanggalMulai = Carbon::parse($tanggalMulai);
        $this->tanggalSelesai = Carbon::parse($tanggalSelesai);
    }

    public function download(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Timesheet');

        // --- Generate date range (all days, not just workdays) ---
        $period = CarbonPeriod::create($this->tanggalMulai, $this->tanggalSelesai);
        $dates = [];
        foreach ($period as $date) {
            $dates[] = $date->copy();
        }
        $totalDates = count($dates);

        // Fixed columns: No(1), Nama(2), NIK(3), No Rekening(4)
        // Then date columns: 5 to 5+totalDates-1
        // Then summary: H, A, I, S, T (Terlambat), Keterangan
        $dateStartCol = 5;
        $dateEndCol   = $dateStartCol + $totalDates - 1;
        $colH     = $dateEndCol + 1;
        $colA     = $dateEndCol + 2;
        $colI     = $dateEndCol + 3;
        $colS     = $dateEndCol + 4;
        $colT     = $dateEndCol + 5;
        $colKet   = $dateEndCol + 6;
        $lastCol  = $colKet;

        $colLetterLast = $this->colLetter($lastCol);

        // ===== ROW 1: Title =====
        $sheet->mergeCells("A1:{$colLetterLast}1");
        $sheet->setCellValue('A1', 'LAPORAN TIMESHEET KEHADIRAN KARYAWAN');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A5F']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // ===== ROW 2: Subtitle org =====
        $sheet->mergeCells("A2:{$colLetterLast}2");
        $sheet->setCellValue('A2', 'UNIVERSITAS DIAN NUSANTARA (UNDIRA)');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(22);

        // ===== ROW 3: Period =====
        $sheet->mergeCells("A3:{$colLetterLast}3");
        $sheet->setCellValue('A3', 'Periode : ' . $this->tanggalMulai->format('d/m/Y') . ' s/d ' . $this->tanggalSelesai->format('d/m/Y'));
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '374151']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(18);

        // ===== ROW 4: Empty spacer =====
        $sheet->getRowDimension(4)->setRowHeight(6);

        // ===== ROW 5: Header =====
        $headerRow = 5;
        $headerStyle = [
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F172A']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '334155']]],
        ];

        $sheet->setCellValue('A' . $headerRow, 'No');
        $sheet->setCellValue('B' . $headerRow, 'Nama Karyawan');
        $sheet->setCellValue('C' . $headerRow, 'NIK');
        $sheet->setCellValue('D' . $headerRow, 'No. Rekening');

        foreach ($dates as $i => $date) {
            $col = $this->colLetter($dateStartCol + $i);
            $dayLabel = $date->format('d') . "\n" . $date->isoFormat('ddd');
            $sheet->setCellValue($col . $headerRow, $dayLabel);
            // Weekend: orange header
            if ($date->isWeekend()) {
                $sheet->getStyle($col . $headerRow)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 8, 'color' => ['rgb' => 'FFFFFF']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EA580C']],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '334155']]],
                ]);
            } else {
                $sheet->getStyle($col . $headerRow)->applyFromArray($headerStyle);
            }
        }

        // Summary headers
        $summaryHeaderStyle = [
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '047857']]],
        ];
        $sheet->setCellValue($this->colLetter($colH) . $headerRow, 'H');
        $sheet->setCellValue($this->colLetter($colA) . $headerRow, 'A');
        $sheet->setCellValue($this->colLetter($colI) . $headerRow, 'I');
        $sheet->setCellValue($this->colLetter($colS) . $headerRow, 'S');
        $sheet->setCellValue($this->colLetter($colT) . $headerRow, 'TL');
        $sheet->getStyle($this->colLetter($colH) . $headerRow . ':' . $this->colLetter($colT) . $headerRow)->applyFromArray($summaryHeaderStyle);

        $sheet->setCellValue($this->colLetter($colKet) . $headerRow, 'Keterangan');
        $sheet->getStyle($this->colLetter($colKet) . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7C3AED']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '6D28D9']]],
        ]);

        // Apply basic header style to fixed columns
        $sheet->getStyle('A' . $headerRow . ':D' . $headerRow)->applyFromArray($headerStyle);
        $sheet->getRowDimension($headerRow)->setRowHeight(32);

        // ===== DATA ROWS =====
        $karyawanList = Karyawan::where('status_aktif', 'aktif')
            ->with(['departemen'])
            ->orderBy('nama_lengkap')
            ->get();

        // Pre-fetch all absensi in range
        $allAbsensi = Absensi::whereIn('karyawan_id', $karyawanList->pluck('id'))
            ->whereBetween('tanggal', [$this->tanggalMulai->format('Y-m-d'), $this->tanggalSelesai->format('Y-m-d')])
            ->get()
            ->groupBy(function ($a) {
                return $a->karyawan_id . '_' . Carbon::parse($a->tanggal)->format('Y-m-d');
            });

        $statusMap = [
            'hadir'     => 'H',
            'terlambat' => 'TL',
            'alpha'     => 'A',
            'izin'      => 'I',
            'sakit'     => 'S',
            'cuti'      => 'C',
        ];
        $statusColors = [
            'H'  => ['bg' => 'D1FAE5', 'fg' => '065F46'],
            'TL' => ['bg' => 'FEF3C7', 'fg' => '92400E'],
            'A'  => ['bg' => 'FEE2E2', 'fg' => '991B1B'],
            'I'  => ['bg' => 'DBEAFE', 'fg' => '1E40AF'],
            'S'  => ['bg' => 'EDE9FE', 'fg' => '5B21B6'],
            'C'  => ['bg' => 'FEF9C3', 'fg' => '713F12'],
            ''   => ['bg' => 'F8FAFC', 'fg' => '94A3B8'],
        ];

        $dataStartRow = $headerRow + 1;
        foreach ($karyawanList as $idx => $karyawan) {
            $row = $dataStartRow + $idx;
            $isEven = ($idx % 2 === 0);
            $baseBg = $isEven ? 'FFFFFF' : 'F8FAFC';

            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValue('B' . $row, $karyawan->nama_lengkap);
            $sheet->setCellValue('C' . $row, $karyawan->nik ?? $karyawan->nip ?? '-');
            $sheet->setCellValue('D' . $row, ($karyawan->no_rekening ? $karyawan->nama_bank . ' - ' . $karyawan->no_rekening : '-'));

            // Base style for row
            $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
                'font' => ['size' => 9],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $baseBg]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
            ]);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getFont()->setBold(true);

            $totalH = 0; $totalA = 0; $totalI = 0; $totalS = 0; $totalTL = 0;

            foreach ($dates as $i => $date) {
                $col = $this->colLetter($dateStartCol + $i);
                $key = $karyawan->id . '_' . $date->format('Y-m-d');
                $absensiRec = $allAbsensi->get($key)?->first();

                if ($date->isWeekend()) {
                    $sheet->setCellValue($col . $row, '-');
                    $sheet->getStyle($col . $row)->applyFromArray([
                        'font' => ['size' => 8, 'color' => ['rgb' => 'CBD5E1']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                    ]);
                    continue;
                }

                $statusRaw = $absensiRec ? $absensiRec->status : '';
                $statusLabel = $statusMap[$statusRaw] ?? '';

                if ($statusLabel === 'H')  $totalH++;
                if ($statusLabel === 'TL') { $totalH++; $totalTL++; }
                if ($statusLabel === 'A')  $totalA++;
                if ($statusLabel === 'I')  $totalI++;
                if ($statusLabel === 'S')  $totalS++;

                $colors = $statusColors[$statusLabel] ?? $statusColors[''];
                $sheet->setCellValue($col . $row, $statusLabel ?: '');
                $sheet->getStyle($col . $row)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 8, 'color' => ['rgb' => $colors['fg']]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colors['bg']]],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                ]);
            }

            // Summary cells
            $summaryData = [$colH => $totalH, $colA => $totalA, $colI => $totalI, $colS => $totalS, $colT => $totalTL];
            $summaryFg   = [$colH => '065F46', $colA => '991B1B', $colI => '1E40AF', $colS => '5B21B6', $colT => '92400E'];
            $summaryBg   = [$colH => 'D1FAE5', $colA => 'FEE2E2', $colI => 'DBEAFE', $colS => 'EDE9FE', $colT => 'FEF3C7'];

            foreach ($summaryData as $c => $val) {
                $colLet = $this->colLetter($c);
                $sheet->setCellValue($colLet . $row, $val);
                $sheet->getStyle($colLet . $row)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => $summaryFg[$c]]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $summaryBg[$c]]],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                ]);
            }

            // Keterangan
            $sheet->setCellValue($this->colLetter($colKet) . $row, '');
            $sheet->getStyle($this->colLetter($colKet) . $row)->applyFromArray([
                'font' => ['size' => 9],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $baseBg]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(20);
        }

        // ===== LEGEND ROW =====
        $legendRow = $dataStartRow + $karyawanList->count() + 1;
        $sheet->mergeCells('A' . $legendRow . ':' . $colLetterLast . $legendRow);
        $sheet->setCellValue('A' . $legendRow, 'Keterangan: H = Hadir   |   TL = Terlambat (dihitung sebagai Hadir)   |   A = Alpha   |   I = Izin   |   S = Sakit   |   C = Cuti   |   - = Hari Libur');
        $sheet->getStyle('A' . $legendRow)->applyFromArray([
            'font' => ['italic' => true, 'size' => 8, 'color' => ['rgb' => '475569']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
        ]);
        $sheet->getRowDimension($legendRow)->setRowHeight(16);

        // ===== Signature row =====
        $signRow = $legendRow + 2;
        $sheet->mergeCells($this->colLetter($lastCol - 2) . $signRow . ':' . $colLetterLast . $signRow);
        $sheet->setCellValue($this->colLetter($lastCol - 2) . $signRow, 'Mengetahui,');
        $sheet->getStyle($this->colLetter($lastCol - 2) . $signRow)->applyFromArray([
            'font' => ['size' => 9],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $signRow2 = $signRow + 4;
        $sheet->mergeCells($this->colLetter($lastCol - 2) . $signRow2 . ':' . $colLetterLast . $signRow2);
        $sheet->setCellValue($this->colLetter($lastCol - 2) . $signRow2, '( _________________________ )');
        $sheet->getStyle($this->colLetter($lastCol - 2) . $signRow2)->applyFromArray([
            'font' => ['size' => 9],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $signRow3 = $signRow2 + 1;
        $sheet->mergeCells($this->colLetter($lastCol - 2) . $signRow3 . ':' . $colLetterLast . $signRow3);
        $sheet->setCellValue($this->colLetter($lastCol - 2) . $signRow3, 'HRD / Manager');
        $sheet->getStyle($this->colLetter($lastCol - 2) . $signRow3)->applyFromArray([
            'font' => ['bold' => true, 'size' => 9],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // ===== COLUMN WIDTHS =====
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(16);
        $sheet->getColumnDimension('D')->setWidth(24);
        foreach ($dates as $i => $date) {
            $sheet->getColumnDimension($this->colLetter($dateStartCol + $i))->setWidth(5);
        }
        foreach ([$colH, $colA, $colI, $colS, $colT] as $c) {
            $sheet->getColumnDimension($this->colLetter($c))->setWidth(6);
        }
        $sheet->getColumnDimension($this->colLetter($colKet))->setWidth(20);

        // Freeze panes: freeze header + first 4 columns
        $sheet->freezePane($this->colLetter($dateStartCol) . ($headerRow + 1));

        // Print settings
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A3);
        $sheet->getPageSetup()->setFitToPage(true);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);

        $filename = 'Timesheet_' . $this->tanggalMulai->format('Ymd') . '_' . $this->tanggalSelesai->format('Ymd') . '.xlsx';

        $response = new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }

    private function colLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex > 0) {
            $colIndex--;
            $letter = chr(65 + ($colIndex % 26)) . $letter;
            $colIndex = (int)($colIndex / 26);
        }
        return $letter;
    }
}
