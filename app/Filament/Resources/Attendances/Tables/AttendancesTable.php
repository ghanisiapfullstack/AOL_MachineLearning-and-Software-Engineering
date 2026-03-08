<?php

namespace App\Filament\Resources\Attendances\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.nim')->label('NIM')->searchable(),
                TextColumn::make('student.name')->label('Nama')->searchable(),
                TextColumn::make('check_in_time')
                    ->label('Waktu Hadir')
                    ->dateTime('d M Y, H:i:s', 'Asia/Jakarta')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('tanggal')
                    ->form([
                        DatePicker::make('dari')->label('Dari Tanggal'),
                        DatePicker::make('sampai')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when($data['dari'], fn($q) => $q->whereDate('check_in_time', '>=', $data['dari']))
                            ->when($data['sampai'], fn($q) => $q->whereDate('check_in_time', '<=', $data['sampai']));
                    }),
            ]);
    }
}