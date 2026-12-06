<?php

namespace App\Filament\Admin\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('filament.user'))
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('filament.status'))
                    ->searchable(),
                TextColumn::make('total')
                    ->label(__('filament.total'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('delivery_price')
                    ->label(__('filament.delivery_price'))
                    ->money()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label(__('filament.phone'))
                    ->searchable(),
                TextColumn::make('tracking_number')
                    ->label(__('filament.tracking_number'))
                    ->searchable(),
                TextColumn::make('shipped_at')
                    ->label(__('filament.shipped_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('delivered_at')
                    ->label(__('filament.delivered_at'))
                    ->dateTime()
                    ->sortable(),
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
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
