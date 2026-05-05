<?php

namespace App\Filament\Resources\Ruangans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class RuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_ruangan')
                    ->label('Nama Ruangan')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Ruang Sidang 1, Lab Komputer A'),

                TextInput::make('lokasi_gedung')
                    ->label('Lokasi / Gedung')
                    ->maxLength(255)
                    ->placeholder('Contoh: Gedung FTIK Lantai 2'),
            ]);
    }
}
