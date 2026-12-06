<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->label(__('filament.user_id'))
                    ->required()
                    ->numeric(),
                TextInput::make('status')
                    ->label(__('filament.status'))
                    ->required()
                    ->default('pending'),
                TextInput::make('total')
                    ->label(__('filament.pending'))
                    ->required()
                    ->numeric(),
                TextInput::make('delivery_price')
                    ->label(__('filament.delivery_price'))
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->prefix('$'),
                TextInput::make('phone')
                    ->label(__('filament.phone'))
                    ->tel()
                    ->required(),
                Textarea::make('address')
                    ->label(__('filament.address'))
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('comment')
                    ->label(__('filament.comment'))
                    ->columnSpanFull(),
                TextInput::make('tracking_number')
                    ->label(__('filament.tracking_number')),
                DateTimePicker::make('shipped_at')
                    ->label(__('filament.shipped_at')),
                DateTimePicker::make('delivered_at')
                    ->label(__('filament.delivered_at'))
            ]);
    }
}
