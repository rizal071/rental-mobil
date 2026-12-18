<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanKeuanganExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $no = 0;

    public function __construct(private Collection $rows) {}

    public function collection()
    {
        // baris terakhir = total
        return $this->rows->push(null);
    }

    public function headings(): array
    {
        return ['No', 'Tanggal Bayar', 'Penyewa', 'Mobil', 'Plat', 'Layanan', 'Tipe', 'Metode', 'Jumlah (Rp)'];
    }

    public function map($row): array
    {
        if ($row === null) {
            return ['', '', '', '', '', '', '', 'TOTAL', $this->rows->filter()->sum('jumlah')];
        }

        return [
            ++$this->no,
            optional($row->dibayar_pada)->format('d/m/Y H:i'),
            $row->spk->penyewa->nama ?? '-',          // SESUAIKAN kolom nama penyewa
            $row->spk->mobil->merk_tipe ?? '-',
            $row->spk->mobil->plat_nomor ?? '-',
            $row->spk->dengan_supir ? 'Dengan Sopir' : 'Tanpa Sopir',
            $row->tipe,
            $row->metode,
            $row->jumlah,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $last = $this->rows->count() + 1;
        return [
            1     => ['font' => ['bold' => true]],
            $last => ['font' => ['bold' => true]],
        ];
    }
}