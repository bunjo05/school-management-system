<?php

namespace App\Filament\Resources\FeeSubCategoryResource\Pages;

use App\Filament\Resources\FeeSubCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFeeSubCategories extends ListRecords
{
    protected static string $resource = FeeSubCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
