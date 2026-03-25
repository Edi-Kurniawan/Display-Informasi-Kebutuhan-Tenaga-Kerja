<?php

namespace App\Filament\Resources\JobRequests;

use App\Filament\Resources\JobRequests\Pages\CreateJobRequest;
use App\Filament\Resources\JobRequests\Pages\EditJobRequest;
use App\Filament\Resources\JobRequests\Pages\ListJobRequests;
use App\Filament\Resources\JobRequests\Schemas\JobRequestForm;
use App\Filament\Resources\JobRequests\Tables\JobRequestsTable;
use App\Models\JobRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JobRequestResource extends Resource
{
    protected static ?string $model = JobRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return JobRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobRequests::route('/'),
            'create' => CreateJobRequest::route('/create'),
            'edit' => EditJobRequest::route('/{record}/edit'),
        ];
    }
}
