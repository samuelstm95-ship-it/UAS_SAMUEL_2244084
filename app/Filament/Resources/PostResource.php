<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// --- DAFTAR IMPORT LENGKAP (Agar tidak error merah) ---
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate'; // Ikon tumpukan dokumen

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->maxLength(255)
                                    // Auto-Slug
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255),
                                
                                // Dropdown untuk memilih Kategori
                                Select::make('category_blog_id')
                                    ->label('Category')
                                    ->relationship('categoryBlog', 'name') // Mengambil data nama dari CategoryBlog
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                FileUpload::make('featured_image')
                                    ->label('Featured Image')
                                    ->image()
                                    ->directory('posts'), // Simpan di folder posts
                            ]),

                        RichEditor::make('content')
                            ->label('Content')
                            ->columnSpanFull(),

                        Toggle::make('is_published')
                            ->label('Is published')
                            ->default(true)
                            ->required(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Featured Image
                ImageColumn::make('featured_image')
                    ->label('Featured Image'),

                // 2. Title
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                // 3. Category (Relasi)
                TextColumn::make('categoryBlog.name')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),

                // 4. Is Published
                IconColumn::make('is_published')
                    ->label('Is published')
                    ->boolean()
                    ->sortable(),

                // 5. Created At
                TextColumn::make('created_at')
                    ->label('Created at')
                    ->date() // Menampilkan Tanggal saja (seperti di gambar: 17 Nov 2025)
                    ->sortable(),
                
                // 6. Id
                TextColumn::make('id')
                    ->label('Id')
                    ->sortable(),

                // 7. Slug
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}