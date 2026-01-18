<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;

class CategoryForm
{
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Category Name')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
