<?php

namespace App\Exports;

use App\Models\Work;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WorksExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $no = 0;

    public function collection(): Enumerable
    {
        return Work::with(['user', 'category', 'genre'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Karya',
            'Penulis',
            'Kategori',
            'Genre',
            'Tanggal Dibuat',
            'Isi Karya',
        ];
    }

    public function map(mixed $row): array
    {
        $this->no++;

        return [
            $this->no,
            $row->title,
            $row->user->name ?? '-',
            $row->category->name ?? '-',
            $row->genre->name ?? '-',
            $row->created_at?->format('d/m/Y'),
            $row->content,
        ];
    }
}
