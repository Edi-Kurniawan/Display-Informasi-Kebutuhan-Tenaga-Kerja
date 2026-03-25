<?php

namespace App\Filament\Exports;

use App\Models\JobRequest;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class JobRequestExporter extends Exporter
{
    protected static ?string $model = JobRequest::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('company.name')->label('Company'),
            ExportColumn::make('position')->label('Position'),
            ExportColumn::make('quantity')->label('Quantity'),
            ExportColumn::make('location')->label('Location'),
            ExportColumn::make('deadline')->label('Deadline'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('queue_number')->label('Queue Number'),
            ExportColumn::make('is_called')->label('Is Called'),
            ExportColumn::make('created_at')->label('Created At'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your job request export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
