<?php

namespace App\Filament\Resources\Animals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnimalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photos')
                    ->label('Zdjęcie')
                    ->state(fn ($record): ?string => $record->photos[0] ?? null)
                    ->disk('public')
                    ->size(70)
                    ->circular(),
                TextColumn::make('name')
                    ->label('Imię')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('species')
                    ->label('Gatunek')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('adoption_status')
                    ->label('Status adopcji')
                    ->badge()
                    ->colors([
                        'success' => 'adopted',
                        'warning' => 'medical_hold',
                        'gray' => 'available',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'adopted' => 'Zaadoptowane',
                        'medical_hold' => 'Wstrzymane medycznie',
                        default => 'Szukam domu',
                    }),
                TextColumn::make('intake_date')
                    ->label('Przyjęte')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('adoption_status')
                    ->label('Status adopcji')
                    ->placeholder('Wszystkie')
                    ->options([
                        'available' => 'Szukam domu',
                        'medical_hold' => 'Wstrzymane medycznie',
                        'adopted' => 'Zaadoptowane',
                    ]),
                SelectFilter::make('species')
                    ->label('Gatunek')
                    ->placeholder('Wszystkie')
                    ->options([
                        'Pies' => 'Pies',
                        'Kot' => 'Kot',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if ($value === 'Pies') {
                            return $query->whereIn('species', ['Pies', 'Dog']);
                        }

                        if ($value === 'Kot') {
                            return $query->whereIn('species', ['Kot', 'Cat']);
                        }

                        return $query;
                    }),
            ])
            ->recordActions([
                EditAction::make()->label('Edytuj'),
                DeleteAction::make()->label('Usuń'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Usuń zaznaczone'),
                ]),
            ])
            ->emptyStateHeading('Brak zwierząt w schronisku');
    }
}
