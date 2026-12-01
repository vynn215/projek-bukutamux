<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GuestsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(private Collection $guests) {}

    public static function columns(): array
    {
        return ['Acara', 'Nama', 'Telepon', 'Email', 'Instansi', 'Alamat', 'Keperluan', 'Kategori',
            'Tuan Rumah', 'Status', 'RSVP', 'Jumlah', 'Check-in', 'Check-out', 'Durasi', 'Ucapan'];
    }

    public function headings(): array
    {
        return self::columns();
    }

    public static function row($g): array
    {
        return [
            $g->event->name, $g->name, $g->phone, $g->email, $g->institution, $g->address, $g->purpose,
            strtoupper($g->category), $g->host_name, $g->status_label, $g->rsvp, $g->pax,
            optional($g->checked_in_at)->format('d/m/Y H:i'), optional($g->checked_out_at)->format('d/m/Y H:i'),
            $g->duration, $g->message,
        ];
    }

    public function collection(): Collection
    {
        return $this->guests->map(fn ($g) => self::row($g));
    }
}
