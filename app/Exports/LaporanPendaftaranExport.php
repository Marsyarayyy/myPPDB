<?php

namespace App\Exports;

use App\Models\Pendaftaran;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanPendaftaranExport extends StringValueBinder
    implements FromCollection, WithHeadings, WithEvents, WithCustomValueBinder
{
    protected $tahun;

    public function __construct($tahun)
    {
        $this->tahun = $tahun;
    }

    /**
     * 🔒 PAKSA kolom tertentu sebagai TEXT
     */
    public function bindValue(Cell $cell, $value)
    {
        // Kolom G = No KK, J = No Telepon
        if (in_array($cell->getColumn(), ['G', 'J'])) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function collection()
    {
        $query = Pendaftaran::where('status', 'Diterima');

        if ($this->tahun) {
            $query->where('unique_code', 'like', "%-{$this->tahun}-%");
        }

        return $query
            ->orderBy('jenjang')
            ->orderBy('created_at')
            ->get()
            ->map(function ($item) {
                return [
                    $item->unique_code,
                    $item->nama_lengkap,
                    $item->tempat_lahir,
                    $item->tanggal_lahir->format('Y-m-d'),
                    $item->jenis_kelamin,
                    $item->alamat,
                    $item->no_kartu_keluarga, // ← AMAN
                    $item->nama_ayah,
                    $item->nama_ibu,
                    $item->no_tlp,            // ← AMAN
                    $item->jenjang,
                    $item->created_at->format('Y-m-d'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Unique Code',
            'Nama Lengkap',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
            'No Kartu Keluarga',
            'Nama Ayah',
            'Nama Ibu',
            'Nomor Telepon',
            'Jenjang',
            'Tanggal Daftar',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $awal  = '20' . substr($this->tahun, 0, 2);
                $akhir = '20' . substr($this->tahun, 2, 2);

                $judul = "DAFTAR SISWA BARU SDIT MISBAHUSSUDUR TP. {$awal}-{$akhir}";

                // Tambah 1 baris judul
                $event->sheet->insertNewRowBefore(1, 1);
                $event->sheet->mergeCells('A1:L1');
                $event->sheet->setCellValue('A1', $judul);

                // Styling
                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                $event->sheet->getRowDimension(1)->setRowHeight(30);
                $event->sheet->getStyle('A2:L2')->getFont()->setBold(true);
            },
        ];
    }
}
