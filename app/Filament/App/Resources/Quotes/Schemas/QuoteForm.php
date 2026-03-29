<?php

namespace App\Filament\App\Resources\Quotes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class QuoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Détails du Devis')
                    ->schema([
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->required()
                            ->label('Client'),
                        TextInput::make('number')
                            ->label('Numéro de devis')
                            ->required()
                            ->default('DEV-' . random_int(100000, 999999))
                            ->unique(ignoreRecord: true),
                        Select::make('status')
                            ->label('Statut')
                            ->options([
                                'draft' => 'Brouillon',
                                'sent' => 'Envoyé',
                                'accepted' => 'Accepté',
                                'rejected' => 'Refusé',
                                'expired' => 'Expiré',
                             ])
                            ->default('draft')
                            ->required(),
                        DatePicker::make('issue_date')
                            ->label('Date d\'émission')
                            ->default(now())
                            ->required(),
                        DatePicker::make('expiry_date')
                            ->label('Date de validité')
                            ->required(),
                        Select::make('currency')
                            ->label('Devise du devis')
                            ->options([
                                'XOF' => 'Franc CFA (XOF)',
                                'USD' => 'Dollar ($)',
                                'EUR' => 'Euro (â‚¬)',
                            ])
                            ->default('XOF')
                            ->required()
                            ->live(),
                    ])->columns(2),

                Section::make('Articles du Devis')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                Select::make('product_id')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->required()
                                    ->label('Produit')
                                    ->live()
                                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                        if (!$state) return;
                                        $product = \App\Models\Product::find($state);
                                        $set('unit_price', $product?->price ?? 0);
                                        $set('description', $product?->name);
                                        self::updateItemTotal($get, $set);
                                        self::updateTotals($get, $set);
                                    }),
                                TextInput::make('description')
                                    ->label('Description')
                                    ->default('')
                                    ->maxLength(255),
                                TextInput::make('quantity')
                                    ->label('Quantité')
                                    ->numeric()
                                    ->default(1)
                                    ->required()
                                    ->minValue(1)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateItemTotal($get, $set);
                                    }),
                                TextInput::make('unit_price')
                                    ->label('Prix Unitaire')
                                    ->numeric()
                                    ->default(0)
                                    ->dehydrated()
                                    ->readOnly()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateItemTotal($get, $set);
                                    }),
                                TextInput::make('total')
                                    ->label('Total')
                                    ->numeric()
                                    ->readOnly(),
                            ])->columns(5)
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateTotals($get, $set);
                            }),
                    ]),

                Section::make('Totaux et Notes')
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Sous-total')
                            ->numeric()
                            ->default(0)
                            ->dehydrated()
                            ->readOnly(),
                        TextInput::make('tax_total')
                            ->label('TVA')
                            ->numeric()
                            ->default(0)
                            ->dehydrated()
                            ->readOnly(),
                        TextInput::make('total')
                            ->label('Total TTC')
                            ->numeric()
                            ->default(0)
                            ->dehydrated()
                            ->readOnly(),
                        Textarea::make('notes')
                            ->label('Notes et Conditions')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }

    public static function updateItemTotal(Get $get, Set $set): void
    {
        $quantity = $get('quantity') ?? 0;
        $unitPrice = $get('unit_price') ?? 0;
        
        $set('total', $quantity * $unitPrice);
    }

    public static function updateTotals(Get $get, Set $set): void
    {
        $items = $get('items') ?? [];
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0);
        }

        $tax = $subtotal * 0.20; // 20% TVA

        $set('subtotal', $subtotal);
        $set('tax_total', $tax);
        $set('total', $subtotal + $tax);
    }
}
