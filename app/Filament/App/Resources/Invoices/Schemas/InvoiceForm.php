<?php

namespace App\Filament\App\Resources\Invoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

/**
 * Definition du formulaire de creation et edition des factures.
 * Gere les calculs dynamiques de totaux et taxes en temps reel via Livewire.
 */
class InvoiceForm
{
    /**
     * Configure le schema complet du formulaire de facturation.
     * 
     * @param Schema $schema
     * @return Schema
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                /**
                 * Section informative : Header de la facture
                 */
                Section::make('Détails de la Facture')
                    ->schema([
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->required()
                            ->label('Client'),
                        TextInput::make('number')
                            ->label('Numéro de facture')
                            ->required()
                            ->default('FACT-' . random_int(100000, 999999))
                            ->unique(ignoreRecord: true),
                        Select::make('status')
                            ->label('Statut')
                            ->options([
                                'draft' => 'Brouillon',
                                'sent' => 'Envoyé',
                                'paid' => 'Payé',
                                'overdue' => 'En retard',
                                'cancelled' => 'Annulé',
                            ])
                            ->default('draft')
                            ->required(),
                        DatePicker::make('issue_date')
                            ->label('Date d\'émission')
                            ->default(now())
                            ->required(),
                        DatePicker::make('due_date')
                            ->label('Date d\'échéance')
                            ->required(),
                        /**
                         * Support multi-devises ajoute selon les besoins metier
                         */
                        Select::make('currency')
                            ->label('Devise de la facture')
                            ->options([
                                'XOF' => 'Franc CFA (XOF)',
                                'USD' => 'Dollar ($)',
                                'EUR' => 'Euro (€)',
                            ])
                            ->default('XOF')
                            ->required()
                            ->live(),
                    ])->columns(2),

                /**
                 * Section interactive : Lignes de produits (Items)
                 */
                Section::make('Articles de la Facture')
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
                                    /**
                                     * Lors de la selection d'un produit, on recupere 
                                     * automatiquement son prix et sa description initiale.
                                     */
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
                            /**
                             * Recalcul global de la facture a chaque modification du Repeater
                             */
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateTotals($get, $set);
                            }),
                    ]),

                /**
                 * Section summary : Recapitulatif des montants
                 */
                Section::make('Totaux et Notes')
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Sous-total')
                            ->numeric()
                            ->default(0)
                            ->dehydrated()
                            ->readOnly(),
                        TextInput::make('tax_total')
                            ->label('Taxes')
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
                            ->label('Notes internes / Mentions spéciales')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }

    /**
     * Calcule le montant total d'une ligne d'article.
     */
    public static function updateItemTotal(Get $get, Set $set): void
    {
        $quantity = $get('quantity') ?? 0;
        $unitPrice = $get('unit_price') ?? 0;
        
        $set('total', $quantity * $unitPrice);
    }

    /**
     * Calcule les montants globaux (HT, Taxes, TTC) de la facture.
     */
    public static function updateTotals(Get $get, Set $set): void
    {
        $items = $get('items') ?? [];
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0);
        }

        /**
         * Application de la TVA par defaut (ex: 20%)
         * Customizable selon la configuration fiscale choisie
         */
        $tax = $subtotal * 0.20; 

        $set('subtotal', $subtotal);
        $set('tax_total', $tax);
        $set('total', $subtotal + $tax);
    }
}
