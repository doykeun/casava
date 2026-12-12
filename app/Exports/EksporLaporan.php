<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Mengubah data laporan (judul, header, baris) menjadi berkas Excel.
 * Data disiapkan oleh LayananLaporan::dataEkspor().
 */
class EksporLaporan implements FromArray, WithHeadings
{
    /**
     * @param  array{judul: string, header: array, baris: array}  $data
     */
    public function __construct(private array $data)
    {
    }

    /**
     * Isi baris tabel (tanpa baris judul kolom).
     */
    public function array(): array
    {
        return $this->data['baris'];
    }

    /**
     * Baris judul kolom (paling atas).
     */
    public function headings(): array
    {
        return $this->data['header'];
    }
}
