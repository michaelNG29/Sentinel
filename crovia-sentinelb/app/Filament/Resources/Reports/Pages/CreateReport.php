<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Filament\Resources\Reports\ReportResource;
use App\Filament\Support\ResolvesLocationFormData;
use Filament\Resources\Pages\CreateRecord;

class CreateReport extends CreateRecord
{
    use ResolvesLocationFormData;

    protected static string $resource = ReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->mutateLocationFormData($data, 'reports', required: true);
    }
}
