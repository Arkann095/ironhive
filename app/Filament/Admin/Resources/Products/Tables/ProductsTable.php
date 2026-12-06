<?php

namespace App\Filament\Admin\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('rating')
                    ->label(__('filament.raiting'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('title')
                    ->label(__('filament.title'))
                    ->searchable(),
                // TextColumn::make('slug')
                //     ->searchable(),
                TextColumn::make('price')
                    ->label(__('filament.price'))
                    ->money()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label(__('filament.category')),
                ImageColumn::make('image')
                    ->label(__('filament.image'))
                    ->disk('public')
                    ->visibility('public')
                    ->circular()
                    ->imageSize(40),
                TextColumn::make('brand')
                    ->label(__('filament.brand'))
                    ->searchable(),
                TextColumn::make('model')
                    ->label(__('filament.model'))
                    ->searchable(),
                TextColumn::make('power')
                    ->label(__('filament.power'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('stock')
                    ->label(__('filament.stock'))
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('filament.is_active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
