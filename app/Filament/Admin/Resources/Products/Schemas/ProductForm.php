<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rating')
                    ->label(__('filament.raiting'))
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('title')
                    ->label(__('filament.title'))
                    ->required(),
                // TextInput::make('slug')
                //     ->required(),
                Textarea::make('description')
                ->label(__('filament.description'))
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label(__('filament.price'))
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Select::make('category_id')
                    ->label(__('filament.category'))
                    ->required()
                    ->relationship('category', 'name'),
                    // ->numeric(),
                TextInput::make('attributes')
                    ->label(__('filament.attributes')),
                FileUpload::make('image')
                    ->label(__('filament.image'))
                    ->image(),
                TextInput::make('brand')
                    ->label(__('filament.brand')),
                TextInput::make('model')
                    ->label(__('filament.model')),
                TextInput::make('power')
                    ->label(__('filament.power'))
                    ->numeric(),
                TextInput::make('stock')
                    ->label(__('filament.stock'))
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label(__('filament.is_active'))
                    ->required(),
            ]);
    }
}
