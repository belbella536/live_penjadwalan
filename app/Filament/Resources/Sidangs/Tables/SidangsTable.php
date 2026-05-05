<?php

namespace App\Filament\Resources\Sidangs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;

class SidangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nim')
        ->label('NIM')
        ->searchable()
        ->weight('bold'),

    TextColumn::make('nama_mahasiswa')
        ->label('Mahasiswa')
        ->searchable()
        ->description(fn ($record): string => $record->prodi->nama_prodi ?? '-'),

    // Memungkinkan admin mengubah status langsung dari grid tabel
    SelectColumn::make('status_penjadwalan')
        ->label('Progress')
        ->options([
            'pendaftaran' => 'Pendaftaran',
            'validasi_berkas' => 'Validasi Berkas',
            'pengajuan_penguji' => 'Pengajuan Penguji',
            'terjadwal' => 'Terjadwal',
            'selesai' => 'Selesai',
        ])
        ->sortable(), 

    TextColumn::make('tanggal_sidang')
        ->label('Jadwal')
        ->date('d M Y')
        ->description(fn ($record): string => $record->jam_sidang ? date('H:i', strtotime($record->jam_sidang)) . ' WIB' : 'Belum ditentukan')
        ->sortable(),

    TextColumn::make('ruangan.nama_ruangan')
        ->label('Ruangan')
        ->searchable()
        ->badge()
        ->color('success'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
