<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Student;
use Filament\Forms\Form;
use App\Models\Attendance;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\AttendanceResource\Pages;
use App\Filament\Resources\AttendanceResource\RelationManagers;
use Faker\Provider\ar_EG\Text;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        // protected static ?string $navigationGroup = 'School Management';

    protected static ?int $navigationSort = 7; // Sort within the group

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                DatePicker::make('date')
                    ->label('Date')
                    ->default(fn (?Attendance $record) => $record ? $record->date : now()->toDateString())
                    ->withoutTime()
                    // ->minDate(today())
                    ->displayFormat('Y-m-d'),

                    // Section Select
                    Select::make('section_id')
                    ->label('Section')
                    ->options(\App\Models\Section::all()->pluck('name', 'id')->toArray())
                    // ->live()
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
                    // ->live()
                    ->reactive()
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
                    ->reactive()
                    ->disabled(fn (callable $get) => !$get('classes_id')),


                // Status Select
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'Absent' => 'Absent',
                        'Present' => 'Present',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.fName')
                    ->label('Student Full Names')
                    ->formatStateUsing(fn($state, $record) => "{$record->student->fName} {$record->student->lName}"),
                TextColumn::make('student.classes.name')
                    ->label('Class'),
                TextColumn::make('student.classes.sections.name'),
                TextColumn::make('date')
                    ->formatStateUsing(fn($state) => \Carbon\Carbon::parse($state)->format('l, F j, Y')),
                BadgeColumn::make('status'),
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
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
