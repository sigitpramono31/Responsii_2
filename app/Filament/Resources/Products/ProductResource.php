<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Pages\ViewProduct; // Pastikan ini ada jika membuat halaman view
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    // Menghubungkan resource dengan Model Product [cite: 169]
    protected static ?string $model = Product::class;

    // Mengubah label di menu navigasi menjadi 'Produk' 
    protected static ?string $navigationLabel = 'Produk';

    // Mengubah ikon navigasi menjadi tas belanja (Heroicon Outlined Shopping Bag) [cite: 171]
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    public static function form(Schema $schema): Schema
    {
        // Memanggil konfigurasi form dari ProductForm.php [cite: 174]
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        // Memanggil konfigurasi tabel dari ProductsTable.php [cite: 177]
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        // Mendaftarkan rute halaman CRUD produk [cite: 181-184]
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}