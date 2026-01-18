<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class ProductForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255),

                // PERBAIKAN DI SINI:
                FileUpload::make('image')
                    ->label('Foto Produk')
                    ->image()
                    ->directory('products') 
                    ->visibility('public') // WAJIB: Agar folder storage bisa diakses Bootstrap
                    ->preserveFilenames()   // Opsional: Agar nama file asli terjaga
                    ->imageEditor()
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->nullable(),

                TextInput::make('price')
                    ->label('Harga')
                    ->numeric()
                    ->prefix('IDR')
                    ->required(),

                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}