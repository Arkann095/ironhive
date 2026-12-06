<?php

namespace App\Filament\Admin\Resources\Reviews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('filament.user'))
                    ->sortable(),
                TextColumn::make('product.title')
                    ->label(__('filament.product'))
                    ->sortable(),
                TextColumn::make('rating')
                    ->label(__('filament.raiting'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('comment')
                    ->label(__('filament.comment'))
                    ->limit(50)
                    ->toggleable(),

                TextColumn::make('admin_response')
                    ->label(__('filament.admin_response'))
                    ->limit(50)
                    ->toggleable(),
                IconColumn::make('is_approved')
                    ->label(__('filament.is_approved'))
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
                   Filter::make('comment_search')
                ->label('Поиск по комментарию')
                ->form([
                    TextInput::make('comment')
                        ->label(__('filament.word_or_phrase'))
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['comment'],
                            fn (Builder $query, $search): Builder => $query->where('comment', 'like', "%{$search}%"),
                        );
                }),
            ])
            ->recordActions([
                // EditAction::make(),
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
