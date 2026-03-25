<?php

namespace App\Filament\Resources\JobRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JobRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company.name')
                    ->label('Company')
                    ->sortable()
                    ->searchable(isIndividual: true),
                TextColumn::make('position')
                    ->searchable(isIndividual: true),
                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable()
                    ->searchable(isIndividual: true),
                TextColumn::make('location')
                    ->searchable(isIndividual: true),
                TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->searchable(isIndividual: true),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(isIndividual: true),
                TextColumn::make('queue_number')
                    ->numeric()
                    ->sortable()
                    ->searchable(isIndividual: true),
                IconColumn::make('is_called')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
