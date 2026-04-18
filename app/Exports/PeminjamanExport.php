<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PeminjamanExport implements FromCollection, WithHeadings
{
    protected $dari;
    protected $sampai;

    public function __construct($dari = null, $sampai = null)
    {
        $this->dari = $dari;
        $this->sampai = $sampai;
    }

    public function collection()
    {
        $query = Peminjaman::with(['user','buku']);

        if ($this->dari) {
            $query->whereDate('tanggal_pinjam', '>=', $this->dari);
        }

        if ($this->sampai) {
            $query->whereDate('tanggal_pinjam', '<=', $this->sampai);
        }

        return $query->get()->map(function ($p) {
            return [
                'User' => $p->user->name,
                'Buku' => $p->buku->judul,
                'Tanggal Pinjam' => $p->tanggal_pinjam,
                'Tanggal Kembali' => $p->tanggal_kembali,
                'Status' => $p->status_display,
                'Denda' => $p->denda_realtime,
                'Status Bayar' => $p->status_bayar_fix,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'User',
            'Buku',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status',
            'Denda',
            'Status Bayar',
        ];
    }
}