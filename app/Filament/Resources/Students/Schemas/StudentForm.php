<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Nama'),
                TextInput::make('nim')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('NIM'),
                FileUpload::make('photo_path')
                    ->image()
                    ->label('Foto'),
            ]);
    }
}