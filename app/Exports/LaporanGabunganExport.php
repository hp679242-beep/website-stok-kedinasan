<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LaporanGabunganExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths, WithEvents
{
    protected $dariTanggal;
    protected $sampaiTanggal;
    protected $ringkasan;

    public function __construct($dariTanggal, $sampaiTanggal)
    {
        $this->dariTanggal   = $dariTanggal;
        $this->sampaiTanggal = $sampaiTanggal;

        $barangs = Barang::with([
            'transaksiMasuk' => fn($q) => $q->whereDate('waktu_masuk', '>=', $dariTanggal)
                                             ->whereDate('waktu_masuk', '<=', $sampaiTanggal),
            'transaksiKeluar' => fn($q) => $q->whereDate('waktu_keluar', '>=', $dariTanggal)
                                              ->whereDate('waktu_keluar', '<=', $sampaiTanggal),
        ])->orderBy('kode_barang')->get();

        $this->ringkasan = $barangs->map(fn($b) => [
            'barang'        => $b,
            'mutasi_tambah' => $b->transaksiMasuk->sum('mutasi_tambah'),
            'mutasi_kurang' => $b->transaksiKeluar->sum('mutasi_kurang'),
            'saldo_awal'    => $b->saldo_awal,
            'saldo_akhir'   => $b->saldo_akhir,
        ]);
    }

    public function collection()
    {
        $rows = collect();
        $no   = 1;

        foreach ($this->ringkasan as $r) {
            $rows->push([
                'no'            => $no++,
                'kode_barang'   => $r['barang']->kode_barang,
                'nama_barang'   => $r['barang']->nama_barang,
                'satuan'        => $r['barang']->satuan,
                'saldo_awal'    => (float) $r['saldo_awal'],
                'mutasi_tambah' => (float) $r['mutasi_tambah'],
                'mutasi_kurang' => (float) $r['mutasi_kurang'],
                'saldo_akhir'   => (float) $r['saldo_akhir'],
                'keterangan'    => $r['barang']->keterangan ?? '-',
            ]);
        }

        // Total row
        $rows->push([
            'no'            => '',
            'kode_barang'   => '',
            'nama_barang'   => '',
            'satuan'        => 'TOTAL',
            'saldo_awal'    => (float) $this->ringkasan->sum('saldo_awal'),
            'mutasi_tambah' => (float) $this->ringkasan->sum('mutasi_tambah'),
            'mutasi_kurang' => (float) $this->ringkasan->sum('mutasi_kurang'),
            'saldo_akhir'   => (float) $this->ringkasan->sum('saldo_akhir'),
            'keterangan'    => '',
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Satuan',
            'Saldo Awal',
            'Mutasi Tambah (+)',
            'Mutasi Kurang (-)',
            'Saldo Akhir',
            'Keterangan',
        ];
    }

    public function title(): string
    {
        return 'Laporan Gabungan';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 14,
            'C' => 34,
            'D' => 10,
            'E' => 16,
            'F' => 18,
            'G' => 18,
            'H' => 16,
            'I' => 28,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Insert 5 baris kop
                $sheet->insertNewRowBefore(1, 5);

                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');
                $sheet->mergeCells('A3:I3');
                $sheet->mergeCells('A4:I4');

                $sheet->setCellValue('A1', 'DINAS KETAHANAN PANGAN DAN PETERNAKAN');
                $sheet->setCellValue('A2', 'Sistem Informasi Manajemen Barang (SIMBA)');
                $sheet->setCellValue('A3', 'LAPORAN GABUNGAN PERSEDIAAN BARANG');
                $sheet->setCellValue('A4', 'Periode: ' .
                    \Carbon\Carbon::parse($this->dariTanggal)->format('d F Y') .
                    ' s/d ' .
                    \Carbon\Carbon::parse($this->sampaiTanggal)->format('d F Y')
                );

                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14, 'name' => 'Arial', 'color' => ['argb' => 'FF1A4D2E']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 11, 'name' => 'Arial', 'color' => ['argb' => 'FF475569']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13, 'name' => 'Arial', 'color' => ['argb' => 'FF92400E']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A4')->applyFromArray([
                    'font'      => ['size' => 10, 'italic' => true, 'name' => 'Arial', 'color' => ['argb' => 'FF64748B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A4:I4')->applyFromArray([
                    'borders' => [
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FFC9A227']],
                    ],
                ]);

                $headingRow  = 6;
                $firstData   = 7;
                $lastData    = $this->ringkasan->count() + 6;
                $totalRowAct = $lastData + 1;

                // Heading
                $sheet->getStyle("A{$headingRow}:I{$headingRow}")->applyFromArray([
                    'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 10, 'name' => 'Arial'],
                    'fill'      => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF1A4D2E'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF145A35']]],
                ]);
                $sheet->getRowDimension($headingRow)->setRowHeight(30);

                // Data rows
                for ($row = $firstData; $row <= $lastData; $row++) {
                    $bgColor = ($row % 2 === 0) ? 'FFF8FDF9' : 'FFFFFFFF';
                    $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                        'font'      => ['size' => 10, 'name' => 'Arial'],
                        'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                    ]);
                    $sheet->getRowDimension($row)->setRowHeight(20);
                }

                // Kolom angka
                $sheet->getStyle("E{$firstData}:H{$lastData}")->applyFromArray([
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                ]);
                $sheet->getStyle("E{$firstData}:H{$lastData}")->getNumberFormat()->setFormatCode('#,##0.##');

                // Mutasi tambah - hijau
                $sheet->getStyle("F{$firstData}:F{$lastData}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FF16A34A']],
                ]);
                // Mutasi kurang - merah
                $sheet->getStyle("G{$firstData}:G{$lastData}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFDC2626']],
                ]);
                // Saldo akhir - bold
                $sheet->getStyle("H{$firstData}:H{$lastData}")->applyFromArray([
                    'font' => ['bold' => true],
                ]);

                // Total row
                $sheet->getStyle("A{$totalRowAct}:I{$totalRowAct}")->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 11, 'name' => 'Arial'],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF8E1']],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FFC9A227']]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                ]);
                $sheet->getStyle("D{$totalRowAct}")->applyFromArray([
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle("E{$totalRowAct}:H{$totalRowAct}")->getNumberFormat()->setFormatCode('#,##0.##');
                $sheet->getStyle("F{$totalRowAct}")->applyFromArray([
                    'font' => ['color' => ['argb' => 'FF16A34A']],
                ]);
                $sheet->getStyle("G{$totalRowAct}")->applyFromArray([
                    'font' => ['color' => ['argb' => 'FFDC2626']],
                ]);
                $sheet->getRowDimension($totalRowAct)->setRowHeight(24);

                // Summary strip (ringkasan di bawah total)
                $sumRow = $totalRowAct + 2;
                $sheet->mergeCells("A{$sumRow}:I{$sumRow}");
                $jumlahBarang = $this->ringkasan->count();
                $sheet->setCellValue("A{$sumRow}",
                    "Jumlah Jenis Barang: {$jumlahBarang} | " .
                    "Total Mutasi Masuk: " . number_format($this->ringkasan->sum('mutasi_tambah'), 0, ',', '.') . " | " .
                    "Total Mutasi Keluar: " . number_format($this->ringkasan->sum('mutasi_kurang'), 0, ',', '.') . " | " .
                    "Total Saldo Akhir: " . number_format($this->ringkasan->sum('saldo_akhir'), 0, ',', '.')
                );
                $sheet->getStyle("A{$sumRow}")->applyFromArray([
                    'font'      => ['size' => 9, 'italic' => true, 'name' => 'Arial', 'color' => ['argb' => 'FF64748B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Tanda tangan
                $signRow = $sumRow + 3;
                $sheet->mergeCells("A{$signRow}:C{$signRow}");
                $sheet->mergeCells("G{$signRow}:I{$signRow}");
                $sheet->setCellValue("A{$signRow}", 'Dibuat Oleh,');
                $sheet->setCellValue("G{$signRow}", 'Mengetahui,');

                $nameRow = $signRow + 4;
                $sheet->mergeCells("A{$nameRow}:C{$nameRow}");
                $sheet->mergeCells("G{$nameRow}:I{$nameRow}");
                $sheet->setCellValue("A{$nameRow}", auth()->user()->name ?? 'Administrator');
                $sheet->setCellValue("G{$nameRow}", '(.................................)');

                $nipRow = $signRow + 5;
                $sheet->mergeCells("A{$nipRow}:C{$nipRow}");
                $sheet->mergeCells("G{$nipRow}:I{$nipRow}");
                $sheet->setCellValue("A{$nipRow}", 'Administrator');
                $sheet->setCellValue("G{$nipRow}", 'NIP. .......................');

                foreach ([$signRow, $nameRow, $nipRow] as $r) {
                    $sheet->getStyle("A{$r}:I{$r}")->applyFromArray([
                        'font'      => ['size' => 10, 'name' => 'Arial'],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                }
                $sheet->getStyle("A{$nameRow}:C{$nameRow}")->applyFromArray([
                    'font'    => ['bold' => true],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $sheet->getStyle("G{$nameRow}:I{$nameRow}")->applyFromArray([
                    'font'    => ['bold' => true],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                $sheet->freezePane("A{$firstData}");
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToPage(true);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getHeaderFooter()->setOddHeader('&C&B&14 Laporan Gabungan Persediaan Barang');
                $sheet->getHeaderFooter()->setOddFooter('&L Dinas Ketahanan Pangan & Peternakan &R Halaman &P dari &N');
            },
        ];
    }
}