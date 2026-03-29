<?php

namespace App\Filament\App\Resources\Customers\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations requises')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom / Raison Sociale')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Adresse E-mail')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('tax_id')
                            ->label('Numéro TVA / NIF')
                            ->maxLength(255),
                    ])->columns(2),

                Section::make('Adresse')
                    ->schema([
                        TextInput::make('address')
                            ->label('Adresse')
                            ->columnSpanFull(),
                        TextInput::make('city')
                            ->label('Ville'),
                        TextInput::make('postal_code')
                            ->label('Code Postal'),
                        TextInput::make('country')
                            ->label('Pays')
                            ->default('Côte d\'Ivoire'),
                    ])->columns(3),
            ]);
    }
}
