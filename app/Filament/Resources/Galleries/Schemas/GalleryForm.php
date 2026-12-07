<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dokumentasi Pelanggan')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Dokumentasi')
                            ->placeholder('Contoh: Serah Terima Innova Zenix — Keluarga Bpk. Hendra')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Serah Terima' => 'Serah Terima Unit',
                                'Wisata & Road Trip' => 'Wisata & Road Trip',
                                'Wedding & VIP' => 'Wedding & VIP',
                                'Korporat' => 'Dinas & Korporat',
                            ])
                            ->default('Serah Terima')
                            ->required(),

                        TextInput::make('customer_name')
                            ->label('Nama Pelanggan / Instansi (Opsional)')
                            ->placeholder('Contoh: Bpk. Hendra / PT Nusantara Energi')
                            ->maxLength(255),

                        DatePicker::make('taken_at')
                            ->label('Tanggal Dokumentasi')
                            ->default(now()),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->helperText('Angka lebih kecil tampil lebih dulu. Bisa juga diatur dengan tombol Naik/Turun di tabel.'),

                        Textarea::make('caption')
                            ->label('Keterangan / Testimoni Singkat (Opsional)')
                            ->rows(3)
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Tampilkan di Halaman Galeri')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Foto Dokumentasi')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Foto Pelanggan')
                            ->helperText('Format JPG/PNG/WebP. Disimpan otomatis di storage publik agar tampil di website.')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('galleries')
                            ->imageEditor()
                            ->required(),
                    ]),
            ]);
    }
}
