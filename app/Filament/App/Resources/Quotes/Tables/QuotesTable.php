<?php

namespace App\Filament\App\Resources\Quotes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use Filament\Notifications\Notification;
use App\Models\Quote;
use App\Models\Invoice;
use App\Mail\QuoteMailable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class QuotesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('number')
                    ->label('Numéro')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('customer.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->colors([
                        'primary' => 'draft',
                        'warning' => 'sent',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                        'secondary' => 'expired',
                    ]),
                \Filament\Tables\Columns\TextColumn::make('issue_date')
                    ->label('Date d\'émission')
                    ->date()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('total')
                    ->label('Total TTC')
                    ->money('XOF')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->url(fn (Quote $record) => route('tenant.quotes.pdf', ['quote' => $record->id]))
                    ->openUrlInNewTab(),
                Action::make('convertToInvoice')
                    ->label('Facturer')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Quote $record) {
                        $invoice = \App\Models\Invoice::create([
                            'customer_id' => $record->customer_id,
                            'number' => 'FACT-' . random_int(100000, 999999),
                            'status' => 'draft',
                            'issue_date' => now(),
                            'due_date' => now()->addDays(30),
                            'subtotal' => $record->subtotal,
                            'tax_total' => $record->tax_total,
                            'total' => $record->total,
                            'notes' => $record->notes . "\n(Généré à partir du devis " . $record->number . ")",
                        ]);

                        foreach ($record->items as $item) {
                            $invoice->items()->create([
                                'product_id' => $item->product_id,
                                'description' => $item->description,
                                'quantity' => $item->quantity,
                                'unit_price' => $item->unit_price,
                                'total' => $item->total,
                            ]);
                        }

                        $record->update(['status' => 'accepted']);

                        \Filament\Notifications\Notification::make()
                            ->title('Devis converti en facture avec succès')
                            ->success()
                            ->send();
                    }),
                Action::make('send_email')
                    ->label('Envoyer par Email')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->action(function (Quote $record) {
                        try {
                            \Illuminate\Support\Facades\Mail::to($record->customer->email)
                                ->send(new \App\Mail\QuoteMailable($record));
                            
                            \Filament\Notifications\Notification::make()
                                ->title('Email envoyé')
                                ->body("Le devis {$record->number} a été envoyé à {$record->customer->email}")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title('Erreur d\'envoi')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
