<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JourneyPhotoResource\Pages;
use App\Filament\Resources\JourneyPhotoResource\RelationManagers;
use App\Models\JourneyPhoto;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class JourneyPhotoResource extends Resource
{
    protected static ?string $model = JourneyPhoto::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('title')
                ->label('Catatan / Nama Foto (Opsional)')
                ->maxLength(255),

            Forms\Components\FileUpload::make('image')
                ->label('Poto')
                ->disk('s3')
                ->image()
                ->directory('journey-photos')
                ->visibility('public')
                ->required(),

            Forms\Components\TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('image')
                ->label('Foto')
                ->disk('s3')
                ->height(60),

            Tables\Columns\TextColumn::make('title')
                ->label('Catatan')
                ->default('-'),

            Tables\Columns\TextColumn::make('sort_order')
                ->label('Urutan')
                ->sortable(),
        ])
        ->defaultSort('sort_order', 'asc')
        ->reorderable('sort_order') // Bisa geser urutan pakai drag & drop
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJourneyPhotos::route('/'),
            'create' => Pages\CreateJourneyPhoto::route('/create'),
            'edit' => Pages\EditJourneyPhoto::route('/{record}/edit'),
        ];
    }
}
