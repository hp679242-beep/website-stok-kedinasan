<?php

namespace App\Exports;

use App\Models\TransaksiMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanMasukExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths, WithEvents
{
    protected $dariTanggal;
    protected $sampaiTanggal;
    protected $barangId;
    protected $transaksis;

    public function __construct($dariTanggal, $sampaiTanggal, $barangId = null)
    {
        $this->dariTanggal    = $dariTanggal;
        $this->sampaiTanggal  = $sampaiTanggal;
        $this->barangId       = $barangId;

        $query = TransaksiMasuk::with('barang', 'user')
            ->whereDate('waktu_masuk', '>=', $dariTanggal)
            ->whereDate('waktu_masuk', '<=', $sampaiTanggal);

        if ($barangId) {
            $query->where('barang_id', $barangId);
        }

        $this->transaksis = $query->orderBy('waktu_masuk')->get();
    }

    public function collection()
    {
        $rows = collect();
        $no   = 1;

        foreach ($this->transaksis as $t) {
            $rows->push([
                'no'             => $no++,
                'no_transaksi'   => $t->no_transaksi,
                'kode_barang'    => $t->barang->kode_barang,
                'nama_barang'    => $t->barang->nama_barang,
                'satuan'         => $t->barang->satuan,
                'saldo_awal'     => (float) $t->saldo_awal,
                'mutasi_tambah'  => (float) $t->mutasi_tambah,
                'saldo_akhir'    => (float) $t->saldo_akhir,
                'sumber'         => $t->sumber ?? '-',
                'keterangan'     => $t->keterangan ?? '-',
                'waktu_masuk'    => $t->waktu_masuk->format('d/m/Y H:i'),
                'dicatat_oleh'   => $t->user->name,
            ]);
        }

        // Baris total
        $rows->push([
            'no'            => '',
            'no_transaksi'  => '',
            'kode_barang'   => '',
            'nama_barang'   => '',
            'satuan'        => 'TOTAL',
            'saldo_awal'    => '',
            'mutasi_tambah' => (float) $this->transaksis->sum('mutasi_tambah'),
            'saldo_akhir'   => '',
            'sumber'        => '',
            'keterangan'    => '',
            'waktu_masuk'   => '',
            'dicatat_oleh'  => '',
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Transaksi',
            'Kode Barang',
            'Nama Barang',
            'Satuan',
            'Saldo Awal',
            'Mutasi Tambah',
            'Saldo Akhir',
            'Sumber / Pemasok',
            'Keterangan',
            'Waktu Masuk',
            'Dicatat Oleh',
        ];
    }

    public function title(): string
    {
        return 'Laporan Masuk';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 20,
            'C' => 12,
            'D' => 30,
            'E' => 10,
            'F' => 14,
            'G' => 14,
            'H' => 14,
            'I' => 22,
            'J' => 25,
            'K' => 18,
            'L' => 18,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row style
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size'  => 11,
                'name'  => 'Arial',
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1A4D2E'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
        ]);

        // Number format untuk kolom angka
        $lastRow = $this->transaksis->count() + 1;
        $sheet->getStyle("F2:H{$lastRow}")->getNumberFormat()
              ->setFormatCode('#,##0.00');

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet    = $event->sheet->getDelegate();
                $lastDataRow = $this->transaksis->count() + 1; // +1 for heading
                $totalRow    = $lastDataRow + 1;

                // ==== KOP / HEADER LAPORAN ====
                // Insert 5 rows di atas untuk kop
                $sheet->insertNewRowBefore(1, 5);

                // Merge untuk judul
                $sheet->mergeCells('A1:L1');
                $sheet->mergeCells('A2:L2');
                $sheet->mergeCells('A3:L3');
                $sheet->mergeCells('A4:L4');

                $sheet->setCellValue('A1', 'DINAS KETAHANAN PANGAN DAN PETERNAKAN');
                $sheet->setCellValue('A2', 'Sistem Informasi Manajemen Barang (SIMBA)');
                $sheet->setCellValue('A3', 'LAPORAN BARANG MASUK');
                $sheet->setCellValue('A4', 'Periode: ' .
                    \Carbon\Carbon::parse($this->dariTanggal)->format('d F Y') .
                    ' s/d ' .
                    \Carbon\Carbon::parse($this->sampaiTanggal)->format('d F Y')
                );

                // Style kop
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14, 'name' => 'Arial', 'color' => ['argb' => 'FF1A4D2E']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 11, 'name' => 'Arial', 'color' => ['argb' => 'FF475569']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13, 'name' => 'Arial', 'color' => ['argb' => 'FF1A4D2E']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A4')->applyFromArray([
                    'font'      => ['size' => 10, 'name' => 'Arial', 'color' => ['argb' => 'FF64748B'], 'italic' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Garis bawah kop
                $sheet->getStyle('A4:L4')->applyFromArray([
                    'borders' => [
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF1A4D2E']],
                    ],
                ]);

                // ==== RECALCULATE ACTUAL ROW POSITIONS (setelah insert 5 rows) ====
                $headingRow  = 6;  // was 1, now +5
                $firstData   = 7;  // was 2
                $lastData    = $this->transaksis->count() + 6; // count + offset
                $totalRowAct = $lastData + 1;

                // ==== STYLE HEADING ====
                $sheet->getStyle("A{$headingRow}:L{$headingRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 10, 'name' => 'Arial'],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1A4D2E']],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF145A35']],
                    ],
                ]);
                $sheet->getRowDimension($headingRow)->setRowHeight(28);

                // ==== STYLE DATA ROWS ====
                if ($this->transaksis->count() > 0) {
                    for ($row = $firstData; $row <= $lastData; $row++) {
                        $bgColor = ($row % 2 === 0) ? 'FFF8FDF9' : 'FFFFFFFF';
                        $sheet->getStyle("A{$row}:L{$row}")->applyFromArray([
                            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                            'font'      => ['size' => 9, 'name' => 'Arial'],
                            'borders'   => [
                                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']],
                            ],
                            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                        ]);
                        $sheet->getRowDimension($row)->setRowHeight(18);
                    }

                    // Kolom angka - right align
                    $sheet->getStyle("F{$firstData}:H{$lastData}")->applyFromArray([
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                    ]);
                    $sheet->getStyle("F{$firstData}:H{$lastData}")->getNumberFormat()
                          ->setFormatCode('#,##0.##');

                    // Mutasi tambah - warna hijau
                    $sheet->getStyle("G{$firstData}:G{$lastData}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['argb' => 'FF16A34A']],
                    ]);

                    // No. transaksi - font mono
                    $sheet->getStyle("B{$firstData}:B{$lastData}")->applyFromArray([
                        'font' => ['name' => 'Courier New', 'size' => 9, 'color' => ['argb' => 'FF16A34A']],
                    ]);

                    // ==== TOTAL ROW ====
                    $sheet->getStyle("A{$totalRowAct}:L{$totalRowAct}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 10, 'name' => 'Arial', 'color' => ['argb' => 'FF1A4D2E']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE8F5EE']],
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF9FD4B8']],
                        ],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                    ]);
                    $sheet->getStyle("E{$totalRowAct}")->applyFromArray([
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                    $sheet->getStyle("G{$totalRowAct}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['argb' => 'FF16A34A']],
                    ]);
                    $sheet->getStyle("G{$totalRowAct}")->getNumberFormat()->setFormatCode('#,##0.##');
                    $sheet->getRowDimension($totalRowAct)->setRowHeight(22);
                }

                // ==== TANDA TANGAN ====
                $signRow = $totalRowAct + 3;
                $sheet->mergeCells("A{$signRow}:D{$signRow}");
                $sheet->mergeCells("I{$signRow}:L{$signRow}");
                $sheet->setCellValue("A{$signRow}", 'Dibuat Oleh,');
                $sheet->setCellValue("I{$signRow}", 'Mengetahui,');

                $nameRow = $signRow + 4;
                $sheet->mergeCells("A{$nameRow}:D{$nameRow}");
                $sheet->mergeCells("I{$nameRow}:L{$nameRow}");
                $sheet->setCellValue("A{$nameRow}", auth()->user()->name ?? 'Administrator');
                $sheet->setCellValue("I{$nameRow}", '(.................................)');

                $nipRow = $signRow + 5;
                $sheet->mergeCells("A{$nipRow}:D{$nipRow}");
                $sheet->mergeCells("I{$nipRow}:L{$nipRow}");
                $sheet->setCellValue("A{$nipRow}", 'Administrator');
                $sheet->setCellValue("I{$nipRow}", 'NIP. .......................');

                foreach ([$signRow, $nameRow, $nipRow] as $r) {
                    $sheet->getStyle("A{$r}:L{$r}")->applyFromArray([
                        'font'      => ['size' => 10, 'name' => 'Arial'],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                }
                $sheet->getStyle("A{$nameRow}:D{$nameRow}")->applyFromArray([
                    'font'    => ['bold' => true],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $sheet->getStyle("I{$nameRow}:L{$nameRow}")->applyFromArray([
                    'font'    => ['bold' => true],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                // Freeze panes pada heading
                $sheet->freezePane("A{$firstData}");

                // Print area & page setup
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToPage(true);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getHeaderFooter()->setOddHeader('&C&B&14 Laporan Barang Masuk');
                $sheet->getHeaderFooter()->setOddFooter('&L Dinas Ketahanan Pangan & Peternakan &R Halaman &P dari &N');
            },
        ];
    }
}