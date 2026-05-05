<?php

namespace App\Filament\Resources\Prodis\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ProdiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_prodi')
                    ->label('Kode Prodi')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50)
                    ->placeholder('Contoh: TI, SI, PAI'),

                TextInput::make('nama_prodi')
                    ->label('Nama Program Studi')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Teknik Informatika'),
            ]);
    }
}
