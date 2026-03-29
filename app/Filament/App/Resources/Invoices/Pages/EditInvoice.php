<?php

namespace App\Filament\App\Resources\Invoices\Pages;

use App\Filament\App\Resources\Invoices\InvoiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('pdf')
                ->label('Télecharger PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(function () {
                    return response()->streamDownload(function () {
                        echo \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['invoice' => $this->record])->output();
                    }, 'Facture-' . $this->record->number . '.pdf');
                }),
            DeleteAction::make(),
        ];
    }
}
