<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use App\Models\Mark;
use Filament\Tables;
use App\Models\Classes;
use App\Models\Student;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\MarkResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\MarkResource\RelationManagers;

class MarkResource extends Resource
{
    protected static ?string $model = Mark::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Student';

        protected static ?int $navigationSort = 6; // Sort within the group

        public static function canAccess(): bool
        {
            $admin = Auth::user();

            return $admin && in_array($admin->role_id, [1, 2, 3, 4]);
        }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Select::make('section_id')
                    ->label('Section')
                    ->options(\App\Models\Section::all()->pluck('name', 'id')->toArray())
                    ->live()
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
                    ->live()
                    ->required()
                    ->disabled(fn (callable $get) => !$get('section_id')),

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
                    ->getSearchResultsUsing(function (string $query, callable $get) {
                        $classId = $get('classes_id'); // Accessing class ID reactively
                        if ($classId) {
                            return Student::whereHas('classes', function ($subQuery) use ($classId) {
                                $subQuery->where('classes.id', $classId);
                            })->where(function ($searchQuery) use ($query) {
                                $searchQuery->where('fName', 'like', "%{$query}%")
                                            ->orWhere('lName', 'like', "%{$query}%");
                            })->limit(50)->get()->mapWithKeys(fn ($student) => [
                                $student->id => "{$student->fName} {$student->lName}"
                            ])->toArray();
                        }
                        return [];
                    })
                    ->required()
                    ->disabled(fn (callable $get) => !$get('classes_id')),
                // Subject
                Select::make('subject_id')
                ->label('Subject')
                ->options(function (callable $get) {
                    $classId = $get('classes_id');
                    return $classId
                        ? \App\Models\Classes::find($classId)->subjects->pluck('name', 'id')
                        : [];
                })
                ->required()
                ->disabled(fn (callable $get) => !$get('classes_id')),  // Disable if no class is selected

                Select::make('types')
                    ->options([
                        'Exams' => 'Exams',
                        'Test' => 'Test'
                    ])
                    ->reactive() // Makes this field reactive
                    ->required(),

                // Conditionally show the 'subType' or 'Type of Test'
                Select::make('subType')
                    ->options([
                        // '' => 'Select Sub-Type',
                        'Beginning of Term' => 'Beginning of Term',
                        'Mid-Term Exams' => 'Mid-Term Exams',
                        'End of Term Exams' => 'End of Term Exams'
                    ])
                    ->visible(fn (callable $get) => $get('types') === 'Exams') // Show only if 'Exams' is selected
                    ->required(fn (callable $get) => $get('types') === 'Exams'),

                TextInput::make('typeOfTest')
                    ->label('Type of Test')
                    ->placeholder('Enter the type of test') // Placeholder for the text input
                    ->visible(fn (callable $get) => $get('types') === 'Test') // Show only if 'Test' is selected
                    ->required(fn (callable $get) => $get('types') === 'Test'),

                Select::make('term')
                    ->options([
                        // '' => 'Select Term',
                        '1st Term' => '1st Term',
                        '2nd Term' => '2nd Term',
                        '3rd Term' => '3rd Term'
                    ]),

                    Select::make('year')
                    ->label('Year')
                    ->options(function () {
                        $currentYear = Carbon::now()->year; // Get the current year
                        $years = [];

                        // Add 5 years before the current year
                        for ($i = 5; $i >= 0; $i--) {
                            $years[$currentYear - $i] = $currentYear - $i;
                        }

                        // Add the current year
                        $years[$currentYear] = $currentYear;

                        // Add 5 years after the current year
                        for ($i = 1; $i <= 5; $i++) {
                            $years[$currentYear + $i] = $currentYear + $i;
                        }

                        return $years;
                    })
                    ->default(Carbon::now()->year) // Default to the current year
                    ->required() // Make it required
                    ->placeholder('Select a year'),

                    TextInput::make('scores')
                        ->label('Scores')
                        ->numeric() // Ensures the input is numeric
                        ->rules('required|numeric|min:0|max:100') // Adds validation for maximum value
                        ->placeholder('Enter a score between 0 and 100')
                        ->required() // Makes the field mandatory
                        ->reactive()
                        ->extraAttributes(['class' => 'appearance-none']), // Hides the spinner

                    select::make('division')
                        ->options([
                            'D1' => 'D1',
                            'D2' => 'D2',
                            'C3' => 'C3',
                            'C4' => 'C4',
                            'C5' => 'C5',
                            'C6' => 'C6',
                            'P7' => 'P7',
                            'P8' => 'P8',
                            'F9' => 'F9'
                        ])
                        ->reactive()
                        ->disabled(fn (callable $get) => !$get('scores')), // Disable if scores is empty,

                    TextInput::make('comment')
                        ->label('Comment')
                        ->required()
                        ->placeholder('Enter a comment')
                        ->reactive()
                        ->extraAttributes(['class' => 'appearance-none']),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.fName')
                    ->label('Full Name')
                    ->getStateUsing(function ($record) {
                        // Accessing the related Student model and concatenating first and last names
                        return $record->student->fName . ' ' . $record->student->lName;
                    }),
                TextColumn::make('student.classes.sections.name')
                    ->label('Section'),
                TextColumn::make('student.classes.name')
                    ->label('Class'),
                TextColumn::make('term')
                    ->label('Term'),
                TextColumn::make('year')
                    ->label('Year'),
                TextColumn::make('subject.name')
                    ->label('Subject'),
                TextColumn::make('types'),
                TextColumn::make('scores')
                    ->label('Scores'),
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
            'index' => Pages\ListMarks::route('/'),
            'create' => Pages\CreateMark::route('/create'),
            'edit' => Pages\EditMark::route('/{record}/edit'),
        ];
    }
}
