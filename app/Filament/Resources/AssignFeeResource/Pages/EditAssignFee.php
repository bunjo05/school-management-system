<?php

namespace App\Filament\Resources\AssignFeeResource\Pages;

use App\Filament\Resources\AssignFeeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAssignFee extends EditRecord
{
    protected static string $resource = AssignFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
