<?php

namespace App\Filament\Resources\JobRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class JobRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('position')
                    ->required(),
                TextInput::make('quantity')
                    ->required()
                    ->numeric(),
                TextInput::make('location')
                    ->required(),
                DatePicker::make('deadline')
                    ->required(),
                Select::make('status')
                    ->options(['baru' => 'Baru', 'proses' => 'Proses', 'terpenuhi' => 'Terpenuhi'])
                    ->default('baru')
                    ->required(),
                TextInput::make('queue_number')
                    ->required()
                    ->numeric(),
                Toggle::make('is_called')
                    ->required(),
            ]);
    }
}
