<?php

namespace App\Filament\Admin\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\DeleteAction;


class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.name'))
                    ->badge()
                    // ->url(fn ($record): string => route('profile', ['user' => $record->id]))
                    ->searchable(),
                TextColumn::make('email')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->label(__('filament.email'))
                    ->limit(10)
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label(__('filament.email_verified_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label(__('filament.phone'))
                    ->searchable(),
                ImageColumn::make('avatar')
                    ->label(__('filament.avatar'))
                    ->disk('public')
                    ->visibility('public')
                    ->circular()
                    ->imageSize(40)
                    ->checkFileExistence(false),
                IconColumn::make('is_admin')
                    ->label(__('filament.is_admin'))
                    ->boolean(),
                TextColumn::make('last_seen_at')
                    ->label(__('filament.last_seen_at'))
                    ->dateTime()
                    ->sortable(),
                // TextColumn::make('remember_until')
                //     ->dateTime()
                //     ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),   
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                \Filament\Actions\Action::make('publish')
                    ->label(__('filament.make_admin'))
                    ->requiresConfirmation()
                    ->action(function (\App\Models\User $record): void {
                        $record->update(['is_admin' => true]);
                }),
            ])
            ->filters([
                TernaryFilter::make('is_admin'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                DeleteBulkAction::make(),
                ]),
            ]);
    }
}
