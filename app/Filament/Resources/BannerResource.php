<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

// Import komponen form
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;

// Import komponen tabel
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255),
                                
                                TextInput::make('subtitle')
                                    ->maxLength(255),

                                // --- PERBAIKAN DI SINI (UPLOAD GAMBAR) ---
                                FileUpload::make('image_url')
                                    ->label('Image')
                                    ->image()
                                    ->disk('public')       // Wajib: Simpan di disk public
                                    ->directory('banners') // Folder penyimpanan
                                    ->visibility('public') // Wajib: Agar bisa dilihat umum
                                    ->columnSpan(1),

                                TextInput::make('link_url')
                                    ->label('Link URL')
                                    ->url()
                                    ->placeholder('https://...'),

                                Select::make('position')
                                    ->options([
                                        'hero' => 'Hero / Utama',
                                        'sidebar' => 'Sidebar',
                                        'footer' => 'Footer',
                                    ])
                                    ->default('hero'),

                                TextInput::make('order_index')
                                    ->numeric()
                                    ->default(0),

                                DateTimePicker::make('start_date')
                                    ->seconds(false),

                                DateTimePicker::make('end_date')
                                    ->seconds(false),
                            ]),

                        Toggle::make('is_active')
                            ->label('Is Active')
                            ->onColor('warning')
                            ->default(true)
                            ->required(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // --- PERBAIKAN DI SINI (TAMPILKAN GAMBAR) ---
                ImageColumn::make('image_url')
                    ->label('Image')
                    ->disk('public'), // Wajib: Ambil dari disk public agar tidak pecah

                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('position')->sortable(),
                ToggleColumn::make('is_active')->label('Active'),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}