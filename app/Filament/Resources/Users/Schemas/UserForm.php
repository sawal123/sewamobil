<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required(),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('phone')
                            ->label('Nomor WhatsApp / HP')
                            ->tel(),

                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),

                        Select::make('roles')
                            ->label('Peran (Role)')
                            ->relationship('roles', 'name')
                            ->preload(),

                        Toggle::make('is_active')
                            ->label('Akun Aktif (Nonaktifkan untuk Blacklist)')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Verifikasi Dokumen Identitas')
                    ->schema([
                        TextInput::make('ktp_number')
                            ->label('Nomor KTP'),

                        FileUpload::make('ktp_photo')
                            ->label('Foto KTP')
                            ->image()
                            ->directory('identities'),

                        TextInput::make('sim_number')
                            ->label('Nomor SIM A'),

                        FileUpload::make('sim_photo')
                            ->label('Foto SIM A')
                            ->image()
                            ->directory('identities'),

                        DateTimePicker::make('sim_verified_at')
                            ->label('Waktu Diverifikasi Admin'),

                        Textarea::make('address')
                            ->label('Alamat Domisili')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
