<?php

namespace App\Filament\Resources\Sidangs\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Group;

class SidangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->schema([
                        // KOLOM KIRI: Data Utama (Lebar: 8)
                        Group::make()
                            ->schema([
                                Section::make('Data Mahasiswa')
                                    ->schema([
                                        TextInput::make('nim')
                                            ->label('NIM')
                                            ->required()
                                            ->maxLength(255),
                                
                                        TextInput::make('nama_mahasiswa')
                                            ->label('Nama Lengkap')
                                            ->required()
                                            ->maxLength(255),
                                
                                        Select::make('prodi_id')
                                            ->label('Program Studi')
                                            ->relationship('prodi', 'nama_prodi')
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                
                                        Textarea::make('judul_skripsi')
                                            ->label('Judul Skripsi')
                                            ->required()
                                            ->columnSpanFull()
                                            ->rows(2),
                                    ])->columns(3),

                                Section::make('Penetapan Penguji')
                                    ->schema([
                                        Select::make('pembimbing_id')
                                            ->label('Pembimbing')
                                            ->relationship('pembimbing', 'nama_dosen')
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                        
                                        Select::make('sekretaris_id')
                                            ->label('Sekretaris Sidang')
                                            ->relationship('sekretaris', 'nama_dosen')
                                            ->searchable()
                                            ->preload(),

                                        Select::make('penguji_1_id')
                                            ->label('Penguji 1')
                                            ->relationship('penguji1', 'nama_dosen')
                                            ->searchable()
                                            ->preload(),
                                        
                                        Select::make('penguji_2_id')
                                            ->label('Penguji 2')
                                            ->relationship('penguji2', 'nama_dosen')
                                            ->searchable()
                                            ->preload(),
                                    ])->columns(2),
                                ])->columnSpan(12),

                        // KOLOM KANAN: Kontrol Panel (Lebar: 4)
                        Group::make()
                            ->schema([
                                Section::make('Progress')
                                    ->schema([
                                        Select::make('status_penjadwalan')
                                            ->label('Status')
                                            ->options([
                                                'pendaftaran' => 'Pendaftaran',
                                                'validasi_berkas' => 'Validasi Berkas',
                                                'pengajuan_penguji' => 'Pengajuan Tim Penguji',
                                                'terjadwal' => 'Terjadwal',
                                                'selesai' => 'Selesai',
                                            ])
                                            ->required()
                                            ->native(false)
                                            ->default('pendaftaran'),
                                    ])->columnSpan(8),

                                Section::make('Jadwal & Lokasi')
                                    ->schema([
                                        DatePicker::make('tanggal_sidang')
                                            ->label('Tanggal')
                                            ->native(false),
                                    
                                        TimePicker::make('jam_sidang')
                                            ->label('Jam')
                                            ->format('H:i')
                                            ->native(false),
                                    
                                        Select::make('ruangan_id')
                                            ->label('Ruangan')
                                            ->relationship('ruangan', 'nama_ruangan')
                                            ->searchable()
                                            ->preload(),

                                        Grid::make(2)
                                            ->schema([
                                                Select::make('semester')
                                                    ->label('Semester')
                                                    ->options([
                                                        'Ganjil' => 'Ganjil',
                                                        'Genap' => 'Genap',
                                                    ])
                                                    ->native(false)
                                                    ->required(),
                                            
                                                TextInput::make('tahun_akademik')
                                                    ->label('Tahun')
                                                    ->placeholder('2025/2026')
                                                    ->required(),
                                            ]),
                                    ]),
                            ])->columnSpan(12),
                        ]),
            ]);
    }
}
