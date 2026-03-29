<?php

namespace App\Filament\App\Resources\Quotes\Pages;

use App\Filament\App\Resources\Quotes\QuoteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditQuote extends EditRecord
{
    protected static string $resource = QuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('pdf')
                ->label('Télecharger PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(function () {
                    return response()->streamDownload(function () {
                        echo \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.quote', ['quote' => $this->record])->output();
                    }, 'Devis-' . $this->record->number . '.pdf');
                }),
            \Filament\Actions\Action::make('convertToInvoice')
                ->label('Convertir en Facture')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->action(function () {
                    $invoice = \App\Models\Invoice::create([
                        'customer_id' => $this->record->customer_id,
                        'number' => 'FACT-' . random_int(100000, 999999),
                        'status' => 'draft',
                        'issue_date' => now(),
                        'due_date' => now()->addDays(30),
                        'subtotal' => $this->record->subtotal,
                        'tax_total' => $this->record->tax_total,
                        'total' => $this->record->total,
                        'notes' => $this->record->notes . "\n(Converti depuis le devis " . $this->record->number . ")",
                    ]);

                    foreach ($this->record->items as $item) {
                        $invoice->items()->create([
                            'product_id' => $item->product_id,
                            'description' => $item->description,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price,
                            'total' => $item->total,
                        ]);
                    }

                    $this->record->update(['status' => 'accepted']);

                    \Filament\Notifications\Notification::make()
                        ->title('Devis converti en facture')
                        ->success()
                        ->send();

                    return redirect(\App\Filament\App\Resources\Invoices\InvoiceResource::getUrl('edit', ['record' => $invoice]));
                }),
            DeleteAction::make(),
        ];
    }
}
