<?php

namespace App\Filament\Resources;

use App\Models\Fee;
use Filament\Forms;
use Filament\Tables;
use App\Models\Student;
use Filament\Forms\Form;
use App\Models\AssignFee;
use Filament\Tables\Table;
use App\Models\FeeCategory;
use App\Models\FeeSubcategory;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\AssignFeeResource\Pages;

class AssignFeeResource extends Resource
{
    protected static ?string $model = AssignFee::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Fees';

    protected static ?int $navigationSort = 4; // Sort within the group

    public static function canAccess(): bool
    {
        $admin = Auth::user();

        return $admin && in_array($admin->role_id, [1, 2, 5]);

    }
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
                    ->multiple()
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
                    ->afterStateUpdated(function (callable $set) {
                        $set('fee_id', null);
                    }),

                // Fee Select
                Select::make('fee_id')
                ->label('Fee')
                ->options(function (callable $get) {
                    $feeCategoryId = $get('fee_category_id');
                    $feeSubcategoryId = $get('fee_subcategory_id');

                    if ($feeSubcategoryId) {
                        // If a fee_subcategory is selected, fetch fees for the subcategory
                        return Fee::where('fee_subcategory_id', $feeSubcategoryId)->pluck('amount', 'id');
                    } elseif ($feeCategoryId) {
                        // If no subcategory exists, fetch fees directly for the category
                        $hasSubcategories = FeeSubcategory::where('fee_category_id', $feeCategoryId)->exists();
                        return !$hasSubcategories
                            ? Fee::where('fee_category_id', $feeCategoryId)->pluck('amount', 'id')
                            : [];
                    }

                    return [];
                })
                ->reactive()
                ->required()
                ->disabled(function (callable $get) {
                    $feeCategoryId = $get('fee_category_id');
                    $hasSubcategories = FeeSubcategory::where('fee_category_id', $feeCategoryId)->exists();
                    return $hasSubcategories && !$get('fee_subcategory_id');
                })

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
                ->label("Student's Class")
                ->getStateUsing(function ($record) {
                    // Retrieve the class name from the pivot table
                    return $record->student->classes->pluck('name')->first();  // Assuming one class per student
                }),
                TextColumn::make('fee_category.name')->label('Fee Category'),
                TextColumn::make('fee_subcategory.name')->label('Fee Subcategory'),
                TextColumn::make('fee.amount')
                ->getStateUsing(function ($record) {
                    return number_format($record->fee->amount); // Format the amount for display
                })
                ->label('Fee Amount'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAssignFees::route('/'),
            'create' => Pages\CreateAssignFee::route('/create'),
            'edit' => Pages\EditAssignFee::route('/{record}/edit'),
        ];
    }
}
