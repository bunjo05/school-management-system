<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\House;
use App\Models\Classes;
use App\Models\Student;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\StudentResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\StudentResource\RelationManagers;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Student';

        protected static ?int $navigationSort = 5; // Sort within the group

        public static function canAccess(): bool
        {
            $admin = Auth::user();

            return $admin && in_array($admin->role_id, [1, 2]);

        }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('fName')
                    ->label('First Name'),
                TextInput::make('lName')
                    ->label('Last Name'),
                DatePicker::make('dob')
                    ->label('Date of Birth'),
                Select::make('gender')
                    ->options([
                        // '' => 'Select Gender',
                        'Female' => 'Female',
                        'Male' => 'Male'
                    ]),
                Select::make('house_id')
                    ->relationship('house', 'name')
                    ->label('Select House')
                    ->options(House::all()->pluck('name', 'id')),
                Select::make('classes')
                    ->relationship('classes', 'name')
                    ->label('Select Class')
                    ->options(Classes::all()->pluck('name', 'id')),

                FileUpload::make('image')
                    ->directory('Students')
                    ->image(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->circular(),
                TextColumn::make('fName')
                    ->label('First Name'),
                TextColumn::make('lName')
                    ->label('Last Name'),
                TextColumn::make('classes.name')
                    ->label('Classes')
                    ->formatStateUsing(fn ($record) => $record->classes->pluck('name')->join(', ')),


                    TextColumn::make('subjects')
                        ->label('Subjects')
                        ->formatStateUsing(fn ($record) => $record->subjects->pluck('name')->join(', ')),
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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
