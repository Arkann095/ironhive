<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;


class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema  
            ->components([
                Grid::make(2)->schema([  
                TextInput::make('name')
                    ->label(__('filament.name'))
                    ->required(),
                TextInput::make('email')
                    ->label(__('filament.email'))
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                DateTimePicker::make('email_verified_at')
                    ->label(__('filament.email_verified_at')),
                TextInput::make('password')
                    ->label(__('filament.password'))
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn ($state) => filled($state)) 
                    ->minLength(8)
                    ->maxLength(255),
                TextInput::make('password_confirmation')
                    ->label(__('filament.password_confirmation'))
					->password(),
                TextInput::make('phone')
                    ->label(__('filament.phone'))
                    ->tel(),
                Textarea::make('address')
                    ->label(__('filament.address'))
                    ->columnSpanFull(),
                FileUpload::make('avatar')
                    ->label(__('filament.avatar'))
                    ->image()
                    ->avatar()
                    ->directory('avatars')    
                    ->visibility('public')
                    ->disk('public') 
                    ->maxSize(2048),
                Toggle::make('is_admin')
                    ->label(__('filament.is_admin'))
                    ->required(),
                DateTimePicker::make('last_seen_at')
                    ->label(__('filament.last_seen_at')),
                // DateTimePicker::make('remember_until'),
                ]),
            ]);
    }
}
