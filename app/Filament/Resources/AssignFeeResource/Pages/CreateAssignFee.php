<?php

namespace App\Filament\Resources\AssignFeeResource\Pages;

use App\Filament\Resources\AssignFeeResource;
use App\Models\AssignFee;
use Filament\Resources\Pages\CreateRecord;

class CreateAssignFee extends CreateRecord
{
    protected static string $resource = AssignFeeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $studentIds = $data['student_id']; // Get the student IDs
        unset($data['student_id']); // Remove student_id from data to avoid conflict

        // Loop through each student ID and create a new record
        foreach ($studentIds as $studentId) {
            AssignFee::create(array_merge($data, ['student_id' => $studentId]));
        }

        // Prevent Filament from creating an additional record by returning an empty array
        return [];
    }

    protected function handleRecordCreation(array $data): AssignFee
    {
        // Return an empty model to prevent default behavior
        return new AssignFee();
    }
}
