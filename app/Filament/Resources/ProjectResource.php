<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Projects';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Utama')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->label('Tipe Karya')
                            ->options([
                                'website_uiux' => 'Website / UI/UX',
                                'design' => 'Graphic Design & Branding',
                            ])
                            ->default('website_uiux')
                            ->required()
                            ->live(), // Supaya form di bawah otomatis berubah

                        Forms\Components\TextInput::make('category')
                            ->label('Kategori Kecil')
                            ->placeholder('Contoh: Web App, UI/UX, Poster, Packaging')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('title')
                            ->label('Judul Proyek')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug (Link Otomatis)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TagsInput::make('tools')
                            ->label('Tools / Tech Stack')
                            ->placeholder('Ketik lalu tekan Enter (misal: Figma, Laravel)')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('summary')
                            ->label('Ringkasan Singkat')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Media & Visual')
                    ->schema([
                        Forms\Components\FileUpload::make('thumbnail')
                        ->disk('public')
                            ->label('Gambar Utama (Thumbnail)')
                            ->image()
                            ->directory('projects/thumbnails')
                            ->required(),

                        Forms\Components\FileUpload::make('gallery')
                            ->label('Galeri Tambahan (Opsional)')
                            ->image()
                            ->disk('public')
                            ->multiple()
                            ->reorderable()
                            ->directory('projects/gallery'),
                    ]),

                // Section ini HANYA muncul jika tipe yang dipilih = website_uiux
                Forms\Components\Section::make('Detail Website & UI/UX')
                    ->visible(fn (Get $get) => $get('type') === 'website_uiux')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        Forms\Components\TextInput::make('live_url')
                            ->label('Link Live Demo / Figma')
                            ->url()
                            ->placeholder('https://...'),

                        Forms\Components\TextInput::make('repo_url')
                            ->label('Link Repository (GitHub)')
                            ->url()
                            ->placeholder('https://github.com/...'),

                        Forms\Components\RichEditor::make('case_study')
                            ->label('Case Study (Masalah → Solusi → Hasil)')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Pengaturan Tampil')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Tampilkan sebagai Karya Unggulan')
                            ->default(false),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Cover')
                    ->disk('public'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->colors([
                        'primary' => 'website_uiux',
                        'warning' => 'design',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'website_uiux' => 'Web / UI/UX',
                        'design' => 'Design',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->visibleFrom('md'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->visibleFrom('md'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Filter Tipe')
                    ->options([
                        'website_uiux' => 'Website / UI/UX',
                        'design' => 'Graphic Design & Branding',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}