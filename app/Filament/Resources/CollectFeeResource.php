<?php

namespace App\Filament\Resources;

use App\Models\Fee;
use Filament\Forms;
use Filament\Tables;
use App\Models\Classes;
use App\Models\Section;
use App\Models\Student;
use Filament\Forms\Form;
use App\Models\AssignFee;
use App\Models\CollectFee;
use Filament\Tables\Table;
use App\Models\FeeCategory;
use App\Models\FeeSubcategory;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CollectFeeResource\Pages;
use App\Filament\Resources\CollectFeeResource\RelationManagers;
use App\Filament\Resources\CollectFeeResource\Pages\EditCollectFee;
use App\Filament\Resources\CollectFeeResource\Pages\ListCollectFees;
use App\Filament\Resources\CollectFeeResource\Pages\CreateCollectFee;

class CollectFeeResource extends Resource
{
    protected static ?string $model = CollectFee::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Fees';

    protected static ?int $navigationSort = 5; // Sort within the group

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Section Select
                Select::make('section_id')
                    ->label('Section')
                    ->options(\App\Models\Section::all()->pluck('name', 'id')->toArray())
                    ->reactive()
                    ->required(),

                // Class Select
                Select::make('classes_id')
                    ->label('Class')
                    ->options(function (callable $get) {
                        $sectionId = $get('section_id');
                        return $sectionId
                            ? \App\Models\Classes::whereHas('sections', function ($query) use ($sectionId) {
                                $query->where('sections.id', $sectionId);
                            })->pluck('name', 'id')
                            : [];
                    })
                    ->reactive()
                    ->required()
                    ->disabled(fn (callable $get) => !$get('section_id')),

                // Student Select
                Select::make('student_id')
                    ->label("Student's Name")
                    ->options(function (callable $get) {
                        $classId = $get('classes_id');
                        return $classId
                            ? Student::whereHas('classes', function ($query) use ($classId) {
                                $query->where('classes.id', $classId);
                            })->get()->mapWithKeys(fn ($student) => [
                                $student->id => "{$student->fName} {$student->lName}"
                            ])
                            : [];
                    })
                    ->searchable()
                    // ->multiple()
                    ->required()
                    ->reactive()
                    ->disabled(fn (callable $get) => !$get('classes_id')),

                // Fee Category Select
                Select::make('fee_category_id')
                ->label('Fee Category')
                ->options(FeeCategory::all()->pluck('name', 'id'))
                ->required() // This ensures it's always filled
                ->reactive()
                ->afterStateUpdated(function (callable $set, $state) {
                    $set('fee_subcategory_id', null);
                    $set('fee_id', null);
                }),


                // Fee Subcategory Select
                Select::make('fee_subcategory_id')
                    ->label('Fee Subcategory')
                    ->options(function (callable $get) {
                        $feeCategoryId = $get('fee_category_id');
                        return $feeCategoryId
                            ? FeeSubcategory::where('fee_category_id', $feeCategoryId)->pluck('name', 'id')
                            : [];
                    })
                    ->reactive()
                    ->required()
                    ->visible(function (callable $get) {
                        $feeCategoryId = $get('fee_category_id');
                        return FeeSubcategory::where('fee_category_id', $feeCategoryId)->exists();
                    })
                    ->disabled(fn (callable $get) => !$get('fee_category_id'))
                    ->afterStateUpdated(function (callable $set, $state, callable $get) {
                    $feeCategoryId = $get('fee_category_id');
                    $feeSubcategoryId = $state; // This can be null if no subcategory is selected
                    $studentId = $get('student_id');

                    // Calculate total fees for the selected fee category
                    $totalFeesQuery = AssignFee::where('assign_fees.student_id', $studentId)
                        ->where('assign_fees.fee_category_id', $feeCategoryId)
                        ->join('fees', 'assign_fees.fee_id', '=', 'fees.id');

                    // If a subcategory is selected, filter by the subcategory
                    if ($feeSubcategoryId) {
                        $totalFeesQuery->where('assign_fees.fee_subcategory_id', $feeSubcategoryId);
                    }

                    $totalFees = $totalFeesQuery->sum('fees.amount');

                    // Calculate collected fees for the selected fee category and subcategory (if any)
                    $collectedFeesQuery = CollectFee::where('student_id', $studentId)
                        ->where('fee_category_id', $feeCategoryId);

                    if ($feeSubcategoryId) {
                        $collectedFeesQuery->where('fee_subcategory_id', $feeSubcategoryId);
                    }

                    $collectedFees = $collectedFeesQuery->sum('amount');

                    // Calculate the remaining amount
                    $remainingAmount = $totalFees - $collectedFees;
                    $set('remaining_amount', $remainingAmount);
                }),


                  // Remaining Amount Display
                TextInput::make('remaining_amount')
                    ->label('Remaining Amount')
                    ->disabled(),

                    TextInput::make('amount')
                    ->label('Enter Amount Received')
                    ->required() // Make the amount field required
                    ->numeric()
                    // ->min(0)
                    ->afterStateUpdated(function (callable $set, $state, callable $get) {
                        // Get the remaining amount
                        $remainingAmount = $get('remaining_amount');

                        // Check if the entered amount is greater than remaining amount
                        if ($state > $remainingAmount) {
                            $set('amount', $remainingAmount); // Reset the amount to remaining amount
                            // Optionally, set an error message
                            $set('error_message', "The amount cannot be greater than the remaining balance.");
                        }
                    }),

                // Error message display
                TextInput::make('error_message')
                    ->label('Error')
                    ->disabled()
                    ->visible(fn (callable $get) => $get('error_message') !== null)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.fName')
                ->label("Student's Name")
                ->getStateUsing(function ($record) {
                    // Concatenate first name and last name
                    return $record->student->fName . ' ' . $record->student->lName;
                }),
                TextColumn::make('student.classes.name')
                ->label("Class")
                ->getStateUsing(function ($record) {
                    // Retrieve the class name from the pivot table
                    return $record->student->classes->pluck('name')->first();  // Assuming one class per student
                }),
            TextColumn::make('fee_category.name')->label('Category'),
            TextColumn::make('fee_subcategory.name')->label('Subcategory'),
            TextColumn::make('amount')->label('Received')
                ->getStateUsing(function ($record) {
                    return number_format($record->amount); // Format the amount for display
                }),
            TextColumn::make('total_received')
                ->label('Total Received')
                ->getStateUsing(function ($record) {
                    // Get the total collected fee for the fee_subcategory
                    $collectedFee = CollectFee::where('collect_fees.student_id', $record->student_id)
                        ->where('collect_fees.fee_category_id', $record->fee_category_id)
                        ->where('collect_fees.fee_subcategory_id', $record->fee_subcategory_id)
                        ->sum('amount'); // Sum the amount from the collected fees

                    // Return the total collected amount, formatted to 2 decimal places
                    return number_format($collectedFee); // Format to 2 decimal places
                }),
            TextColumn::make('remaining_amount')
                ->label('Balance')
                ->getStateUsing(function ($record) {
                    // Get the total assigned fee for the fee_subcategory by joining fees table
                    $totalFee = AssignFee::where('assign_fees.student_id', $record->student_id)
                        ->where('assign_fees.fee_category_id', $record->fee_category_id)
                        ->where('assign_fees.fee_subcategory_id', $record->fee_subcategory_id)
                        ->join('fees', 'assign_fees.fee_id', '=', 'fees.id') // Join with the fees table
                        ->sum('fees.amount'); // Sum the amount from the fees table

                    // Get the total collected fee for the fee_subcategory
                    $collectedFee = CollectFee::where('collect_fees.student_id', $record->student_id)
                        ->where('collect_fees.fee_category_id', $record->fee_category_id)
                        ->where('collect_fees.fee_subcategory_id', $record->fee_subcategory_id)
                        ->sum('amount');

                    // Calculate remaining balance
                    $remainingAmount = $totalFee - $collectedFee;

                    // Ensure non-negative remaining balance and format it
                    return number_format($remainingAmount > 0 ? $remainingAmount : 0); // Format to 2 decimal places
                }),

            TextColumn::make('created_at')->label('Collected At')->date(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCollectFees::route('/'),
            'create' => Pages\CreateCollectFee::route('/create'),
            'edit' => Pages\EditCollectFee::route('/{record}/edit'),
        ];
    }
}
