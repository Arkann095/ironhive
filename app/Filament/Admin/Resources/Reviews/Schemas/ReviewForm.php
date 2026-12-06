<?php

namespace App\Filament\Admin\Resources\Reviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label(__('filament.user'))
                    ->relationship('user', 'name')
                    ->required(),

                Select::make('product_id')
                    ->label(__('filament.product'))
                    ->relationship('product', 'title')
                    ->required(),

                TextInput::make('rating')
                    ->label(__('filament.raiting'))
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5),

                Textarea::make('comment')
                    ->label(__('filament.comment'))
                    ->columnSpanFull(),

                Toggle::make('is_approved')
                    ->label(__('filament.is_approved'))
                    ->required(),

                Textarea::make('admin_response')
                    ->label(__('filament.admin_response'))
                    ->columnSpanFull(),
            ]);
    }
}