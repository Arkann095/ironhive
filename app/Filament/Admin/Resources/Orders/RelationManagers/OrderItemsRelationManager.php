<?php

namespace App\Filament\Admin\Resources\Orders\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'orderItems';

    public function __construct()
    {
        static::$title = __('filament.order_items');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label(__('filament.product'))
                    ->relationship('product', 'title')
                    ->required(),
                TextInput::make('quantity')
                    ->label(__('filament.quantity'))
                    ->numeric()
                    ->required(),
                TextInput::make('price')
                    ->label(__('filament.price'))
                    ->numeric()
                    ->prefix('₽')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.title')
            ->columns([
                TextColumn::make('product.title')
                    ->label(__('filament.product'))
                    ->searchable(),
                TextColumn::make('quantity')
                    ->label(__('filament.quantity'))
                    ->numeric(),
                TextColumn::make('price')
                    ->label(__('filament.price'))
                    ->money('RUB'),
            ])
            ->filters([])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}