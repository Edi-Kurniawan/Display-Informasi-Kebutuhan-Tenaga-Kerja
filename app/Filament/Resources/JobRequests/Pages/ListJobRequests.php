<?php

namespace App\Filament\Resources\JobRequests\Pages;

use App\Filament\Resources\JobRequests\JobRequestResource;
use App\Filament\Exports\JobRequestExporter;
use Filament\Actions\CreateAction;
use Filament\Actions\ExportAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Resources\Pages\ListRecords;

class ListJobRequests extends ListRecords
{
    protected static string $resource = JobRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(JobRequestExporter::class)
                ->formats([
                    ExportFormat::Xlsx,
                ])
                ->columnMapping(false),
            CreateAction::make(),
        ];
    }
}
