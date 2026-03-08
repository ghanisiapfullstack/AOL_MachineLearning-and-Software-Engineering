<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Attendance::with('student')->get();
    }

    public function headings(): array
    {
        return ['NIM', 'Nama', 'Waktu Hadir'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->student->nim,
            $attendance->student->name,
            \Carbon\Carbon::parse($attendance->check_in_time)->setTimezone('Asia/Jakarta')->format('d M Y, H:i:s'),
        ];
    }
}