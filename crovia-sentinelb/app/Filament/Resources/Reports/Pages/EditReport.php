<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Filament\Resources\Reports\ReportResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditReport extends EditRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = ReportResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $this->fillLocationFormData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->mutateLocationFormData($data, 'reports', required: true);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
