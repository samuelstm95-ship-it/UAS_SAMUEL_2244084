<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingSeoResource\Pages;
use App\Models\SettingSeo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// --- DAFTAR IMPORT LENGKAP (Agar tidak error merah) ---
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;

class SettingSeoResource extends Resource
{
    protected static ?string $model = SettingSeo::class;

    // Ikon folder atau globe biasanya cocok untuk SEO
    protected static ?string $navigationIcon = 'heroicon-o-folder'; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->label('Title / Page Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: teknologi-terbaru'),

                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('meta_keywords')
                            ->label('Meta Keywords')
                            ->placeholder('seo, laravel, website')
                            ->columnSpanFull(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Title
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                // 2. Meta description
                TextColumn::make('meta_description')
                    ->label('Meta description')
                    ->limit(50) // Membatasi teks agar tabel tidak berantakan
                    ->searchable(),

                // 3. Updated at
                TextColumn::make('updated_at')
                    ->label('Updated at')
                    ->dateTime() // Menampilkan tanggal dan jam lengkap
                    ->sortable(),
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
            'index' => Pages\ListSettingSeos::route('/'),
            'create' => Pages\CreateSettingSeo::route('/create'),
            'edit' => Pages\EditSettingSeo::route('/{record}/edit'),
        ];
    }
}