<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nim')->label('NIM')->searchable(),
                TextColumn::make('name')->label('Nama')->searchable(),
                ImageColumn::make('photo_path')->label('Foto'),
            ]);
    }
}