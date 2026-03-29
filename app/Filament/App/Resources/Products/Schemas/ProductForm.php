<?php

namespace App\Filament\App\Resources\Products\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations Produit / Service')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('price')
                            ->label('Prix')
                            ->required()
                            ->numeric(),
                        \Filament\Forms\Components\Select::make('currency')
                            ->label('Devise')
                            ->options([
                                'XOF' => 'Franc CFA (XOF)',
                                'USD' => 'Dollar ($)',
                                'EUR' => 'Euro (â‚¬)',
                            ])
                            ->default('XOF')
                            ->required(),
                        Textarea::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Actif')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
