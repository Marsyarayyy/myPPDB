<?php

namespace App\Exports;

use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanPendaftaranExport implements FromCollection, WithHeadings
{
    protected $tahun;

    public function __construct($tahun)
    {
        $this->tahun = $tahun;
    }

    public function collection()
    {
        $query = Pendaftaran::where('status', 'Diterima');

        if ($this->tahun) {
            $query->where('unique_code', 'like', "%-{$this->tahun}-%");
        }

        return $query->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    $item->unique_code,
                    $item->nama_lengkap,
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
            'Jenjang',
            'Tanggal Daftar',
        ];
    }
}
