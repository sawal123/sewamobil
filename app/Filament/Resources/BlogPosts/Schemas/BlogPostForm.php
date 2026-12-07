<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Artikel')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Artikel')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state)))
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('blog_category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Textarea::make('excerpt')
                            ->label('Ringkasan Singkat (Excerpt)')
                            ->helperText('Tampil di kartu daftar artikel dan menjadi fallback Meta Description.')
                            ->rows(3)
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->label('Isi Artikel Lengkap')
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('blog/attachments')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Publikasi & Gambar Cover')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Gambar Cover (Thumbnail)')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('blog')
                            ->imageEditor()
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label('Status Publikasi')
                            ->options([
                                'draft' => 'Draft (Belum Tayang)',
                                'published' => 'Published (Tayang di Website)',
                            ])
                            ->default('published')
                            ->required(),

                        DateTimePicker::make('published_at')
                            ->label('Waktu Tayang')
                            ->default(now()),

                        Select::make('author_id')
                            ->label('Penulis')
                            ->relationship('author', 'name')
                            ->default(fn () => auth()->id())
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(3),

                Section::make('SEO Khusus Artikel (Opsional)')
                    ->description('Kosongkan untuk otomatis menggunakan Judul & Ringkasan artikel.')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(120)
                            ->columnSpanFull(),

                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull(),

                        TextInput::make('meta_keywords')
                            ->label('Meta Keywords (pisahkan dengan koma)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
