<?php

namespace App\Filament\Resources\Tenants\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Identifiant')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('plan')
                    ->label('Plan')
                    ->badge()
                    ->colors([
                        'gray' => 'free',
                        'info' => 'starter',
                        'warning' => 'pro',
                        'success' => 'enterprise',
                    ])
                    ->icons([
                        'heroicon-o-gift' => 'free',
                        'heroicon-o-rocket-launch' => 'starter',
                        'heroicon-o-star' => 'pro',
                        'heroicon-o-building-office' => 'enterprise',
                    ]),

                TextColumn::make('domains.domain')
                    ->label('Domaines')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('plan')
                    ->label('Plan')
                    ->options([
                        'free' => 'Gratuit',
                        'starter' => 'Starter',
                        'pro' => 'Professionnel',
                        'enterprise' => 'Entreprise',
                    ]),
            ])
            ->recordActions([
                Action::make('impersonate')
                    ->label('S\'authentifier')
                    ->icon('heroicon-o-arrow-right-start-on-rectangle')
                    ->color('success')
                    ->url(fn (\App\Models\Tenant $record): string => tenant_route(
                        $record->domains->first()->domain,
                        'tenant.impersonate',
                        ['token' => tenancy()->impersonate($record, 1, '/')->token]
                    ))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
