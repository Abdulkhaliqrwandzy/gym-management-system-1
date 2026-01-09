<?php

namespace App\Exports;

use App\Models\Course;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CoursesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Course::with('trainer')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Description',
            'Trainer',
            'Max Members',
            'Price Per Session',
            'Difficulty Level',
            'Is Active',
            'Current Members',
            'Created At',
        ];
    }

    public function map($course): array
    {
        return [
            $course->id,
            $course->name,
            $course->description,
            $course->trainer->name ?? 'N/A',
            $course->max_members,
            $course->price_per_session,
            $course->difficulty_level,
            $course->is_active ? 'Yes' : 'No',
            $course->current_members,
            $course->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
