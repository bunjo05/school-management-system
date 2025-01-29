<?php

namespace App\Filament\Resources\CollectFeeResource\Pages;

use App\Filament\Resources\CollectFeeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCollectFee extends EditRecord
{
    protected static string $resource = CollectFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
