<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Resources\SettingResource\RelationManagers;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

public static function form(Form $form): Form
{
    return $form->schema([
        \Filament\Forms\Components\Section::make('Detail Pengaturan')
            ->schema(function ($record) {
                // Ambil key dari baris yang sedang diedit
                $key = $record?->key;

                // Siapkan array field (Key tetap muncul paling atas)
                $fields = [
                    \Filament\Forms\Components\TextInput::make('key')
                        ->label('Nama Pengaturan')
                        ->disabled()
                        ->dehydrated(),
                ];

                // Pilih tipe input 'value' secara dinamis berdasarkan key
                // Dengan cara ini, hanya akan ada SATU field bernama 'value'
                if ($key === 'school_logo') {
                    $fields[] = \Filament\Forms\Components\FileUpload::make('value')
                        ->label('Logo Sekolah')
                        ->image()
                        ->directory('school')
                        ->required();
                } elseif ($key === 'theme') {
                    $fields[] = \Filament\Forms\Components\Select::make('value')
                        ->label('Pilihan Warna')
                        ->options([
                            'green' => 'Hijau', 'red' => 'Merah', 'pink' => 'Pink',
                            'blue' => 'Biru', 'yellow' => 'Kuning', 'purple' => 'Ungu', 'gray' => 'Abu-Abu'
                        ])->required();
                } elseif ($key === 'cta_url') {
                    $fields[] = \Filament\Forms\Components\TextInput::make('value')
                        ->label('Link Tujuan CTA (URL)')
                        ->url()
                        ->required();
                } elseif ($key === 'cta_text') {
                    $fields[] = \Filament\Forms\Components\Textarea::make('value')
                        ->label('Pesan Deskripsi CTA')
                        ->rows(3)
                        ->required();
                } else {
                    // Untuk school_name, school_tagline, address, phone, email, whatsapp, cta_judul, footer_text
                    $fields[] = \Filament\Forms\Components\TextInput::make('value')
                        ->label('Isi Data')
                        ->required();
                }

                return $fields;
            })
    ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('key')
                ->label('Pengaturan')
                ->formatStateUsing(fn ($state) => str($state)->replace('_', ' ')->title()),
            \Filament\Tables\Columns\TextColumn::make('value')
                ->label('Isi Terkini')
                ->badge()
                ->color(fn ($record) => $record->key === 'theme' ? 'info' : 'gray'),
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }

    // Tambahkan fungsi ini untuk menyembunyikan tombol 'New' secara total
    public static function canCreate(): bool
    {
        return false;
    }

    // Jika Bapak juga ingin mencegah admin menghapus setting yang sudah ada:
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }
}
