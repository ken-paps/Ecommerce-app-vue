<?php

namespace App\Filament\Resources\SpecificationsResource\Pages;

use App\Filament\Resources\SpecificationsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSpecifications extends ListRecords
{
    protected static string $resource = SpecificationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
