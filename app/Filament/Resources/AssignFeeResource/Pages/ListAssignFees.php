<?php

namespace App\Filament\Resources\AssignFeeResource\Pages;

use App\Filament\Resources\AssignFeeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAssignFees extends ListRecords
{
    protected static string $resource = AssignFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
