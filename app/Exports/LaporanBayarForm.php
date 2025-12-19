<?php

namespace App\Exports;

use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanBayarForm implements FromCollection, WithHeadings, WithEvents
{
    protected $harga = 350000;
    protected $total = 0;

    public function collection()
    {
        $data = Pendaftaran::where('status', 'Diterima')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($item) {
                $this->total += $this->harga;

                return [
                    'tanggal' => $item->created_at->format('Y-m-d'),
                    'kode'    => $item->unique_code,
                    'nama'    => $item->nama_lengkap,
                    'jenjang' => $item->jenjang,
                    'harga'   => $this->harga,
                ];
            });

        return $data;
    }

    public function headings(): array
    {
        return [
            'Tanggal Isi Form',
            'No Pendaftaran',
            'Nama Lengkap',
            'Jenjang',
            'Harga Dibayarkan',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $lastRow = $event->sheet->getHighestRow() + 1;

                $event->sheet->setCellValue("D{$lastRow}", 'TOTAL');
                $event->sheet->setCellValue("E{$lastRow}", $this->total);

                // Bold TOTAL
                $event->sheet->getStyle("D{$lastRow}:E{$lastRow}")
                    ->getFont()->setBold(true);
            }
        ];
    }
}
