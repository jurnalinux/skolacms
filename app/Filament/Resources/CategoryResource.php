<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
return $form->schema([
        Forms\Components\TextInput::make('name')->required()->live(onBlur: true)
            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', str($state)->slug())),
        Forms\Components\TextInput::make('slug')->required(),
        Forms\Components\FileUpload::make('image')->image()->directory('categories')->required(),
        Forms\Components\Textarea::make('description')->rows(5)->required(),
        // Tambahkan Repeater untuk Galeri Turunan di dalam Kategori
        Forms\Components\Repeater::make('galleries')
    ->relationship('galleries')
    ->schema([
        Forms\Components\FileUpload::make('image')
            ->image()
            ->directory('galleries')
            ->required(),
        Forms\Components\TextInput::make('title')
            ->label('Judul Foto')
            ->placeholder('Contoh: Ruang Lab IPA'),
        Forms\Components\Textarea::make('description')
            ->label('Deskripsi Foto')
            ->rows(3),
    ])
    ->grid(2)
    ->columnSpanFull()
    ]);
    }

public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Menampilkan Foto Thumbnail
            ImageColumn::make('image')
                ->label('Foto Utama')
                ->circular(), // Biar bentuknya bulat estetik

            // Menampilkan Nama Kategori
            TextColumn::make('name')
                ->label('Nama Kategori')
                ->searchable() // Agar bisa dicari
                ->sortable(),  // Agar bisa diurutkan

            // Menampilkan Slug
            TextColumn::make('slug')
                ->color('gray'),

            // Menampilkan cuplikan deskripsi (biar tidak kepanjangan)
            TextColumn::make('description')
                ->label('Deskripsi')
                ->limit(50), // Batasi 50 karakter saja di tabel

            TextColumn::make('created_at')
                ->label('Dibuat Pada')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            //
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
