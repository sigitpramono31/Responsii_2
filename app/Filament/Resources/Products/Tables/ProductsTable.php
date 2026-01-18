<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Menampilkan Foto Produk [cite: 198]
                ImageColumn::make('image')
                    ->label('Foto')
                    ->circular(),

                // Menampilkan Nama Produk yang bisa diurutkan dan dicari [cite: 203]
                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->sortable()
                    ->searchable(),

                // Menampilkan Nama Kategori melalui relasi [cite: 114, 203]
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable()
                    ->searchable(),

                // Menampilkan Harga dengan format mata uang 
                TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
            ])
            ->filters([
                // Tempat untuk menambahkan filter jika diperlukan [cite: 205]
            ])
            ->actions([
                // Menambahkan aksi Lihat, Ubah, dan Hapus pada setiap baris [cite: 207-210]
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                // Menambahkan aksi massal untuk menghapus banyak data sekaligus [cite: 212-214]
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}