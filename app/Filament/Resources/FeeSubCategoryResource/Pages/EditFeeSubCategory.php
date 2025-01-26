<?php

namespace App\Filament\Resources\FeeSubCategoryResource\Pages;

use App\Filament\Resources\FeeSubCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFeeSubCategory extends EditRecord
{
    protected static string $resource = FeeSubCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
