<?php

namespace App\Filament\Resources\CollectFeeResource\Pages;

use App\Filament\Resources\CollectFeeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCollectFees extends ListRecords
{
    protected static string $resource = CollectFeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
