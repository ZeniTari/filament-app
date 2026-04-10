<?php

namespace App\Filament\Resources\Animals\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AnimalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('AnimalTabs')
                    ->tabs([
                        Tab::make('Dane')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Imię')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('species')
                                    ->label('Gatunek')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('breed')
                                    ->label('Rasa')
                                    ->maxLength(255),
                                Select::make('sex')
                                    ->label('Płeć')
                                    ->placeholder('wybierz opcję')
                                    ->options([
                                        'male' => 'Samiec',
                                        'female' => 'Samica',
                                    ]),
                                DatePicker::make('birth_date')
                                    ->label('Data urodzenia'),
                                DatePicker::make('intake_date')
                                    ->label('Data przyjęcia')
                                    ->required(),
                                Toggle::make('is_neutered')
                                    ->label('Wysterylizowane / wykastrowane')
                                    ->inline(false),
                                Textarea::make('description')
                                    ->label('Opis')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                FileUpload::make('photos')
                                    ->label('Zdjęcia')
                                    ->disk('public')
                                    ->directory('animals')
                                    ->visibility('public')
                                    ->image()
                                    ->multiple()
                                    ->reorderable()
                                    ->openable()
                                    ->downloadable()
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                        Tab::make('Historia leczenia')
                            ->schema([
                                Repeater::make('healthRecords')
                                    ->label('Karty zdrowia')
                                    ->addActionLabel('Dodaj kartę zdrowia')
                                    ->relationship()
                                    ->schema([
                                        DatePicker::make('visited_at')
                                            ->label('Data wizyty')
                                            ->required(),
                                        TextInput::make('veterinarian')
                                            ->label('Weterynarz')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('diagnosis')
                                            ->label('Rozpoznanie')
                                            ->required()
                                            ->maxLength(255),
                                        Textarea::make('treatment')
                                            ->label('Leczenie')
                                            ->rows(3),
                                        Textarea::make('notes')
                                            ->label('Notatki')
                                            ->rows(3),
                                        DatePicker::make('next_visit_at')
                                            ->label('Kolejna wizyta'),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(0)
                                    ->collapsible()
                                    ->cloneable()
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Adopcja')
                            ->disabled(fn (): bool => auth()->user()?->isVolunteer() ?? false)
                            ->schema([
                                Select::make('adoption_status')
                                    ->label('Status adopcji')
                                    ->placeholder('Wybierz status')
                                    ->options([
                                        'available' => 'Szukam domu',
                                        'medical_hold' => 'Wstrzymane medycznie',
                                        'adopted' => 'Zaadoptowane',
                                    ])
                                    ->required()
                                    ->live(),
                                DatePicker::make('adopted_at')
                                    ->label('Data adopcji')
                                    ->visible(fn (Get $get): bool => $get('adoption_status') === 'adopted'),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
