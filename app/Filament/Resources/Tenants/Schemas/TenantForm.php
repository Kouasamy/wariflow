<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informations de l\'entreprise')
                    ->description('Détails principaux du tenant')
                    ->icon('heroicon-o-building-office')
                    ->schema([
                        TextInput::make('id')
                            ->label('Identifiant (slug)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->alphaDash()
                            ->maxLength(255)
                            ->helperText('Identifiant unique utilisé pour le sous-domaine (ex: acme → acme.wariflow.com)')
                            ->disabled(fn (string $operation) => $operation === 'edit'),

                        \Filament\Forms\Components\Select::make('plan')
                            ->label('Plan d\'abonnement')
                            ->options([
                                'free' => '🆓 Gratuit',
                                'starter' => '🚀 Starter',
                                'pro' => '⭐ Professionnel',
                                'enterprise' => '🏢 Entreprise',
                            ])
                            ->default('free')
                            ->required()
                            ->native(false),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make('Domaines')
                    ->description('Domaines associés à ce tenant')
                    ->icon('heroicon-o-globe-alt')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('domains')
                            ->relationship('domains')
                            ->schema([
                                TextInput::make('domain')
                                    ->label('Domaine')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Ex: acme.localhost ou billing.acme-corp.com'),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Ajouter un domaine')
                            ->collapsible(),
                    ]),
            ]);
    }
}
