<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Student;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\MultiSelect;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\RelationManagers;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        protected static ?string $navigationGroup = 'Users';

        protected static ?int $navigationSort = 1; // Sort within the group

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

             TextInput::make('name')
                    ->required()
                    ->label('Name'),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->label('Email'),


                    // TextInput::make('password')
                    // ->label('Password')
                    // ->password()
                    // ->minLength(8)
                    // ->dehydrateStateUsing(function ($state) {
                    //     // If password is provided, hash it, otherwise return null (don't update password)
                    //     return $state ? bcrypt($state) : null;
                    // })
                    // ->nullable() // Make the field optional
                    // ->helperText('Leave blank to keep the current password.'),

                    TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->minLength(8)
                        ->dehydrateStateUsing(fn ($state) => $state ? bcrypt($state) : null) // Hash only if provided
                        ->nullable() // Make the field optional
                        ->helperText('Leave blank to keep the current password.'),

                TextInput::make('password_confirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->same('password')
                    ->nullable(), // Make the field optional

                MultiSelect::make('students')
                    ->label('Assign Students')
                    ->options(Student::all()->pluck('fName', 'id')) // Display all students
                    ->placeholder('Select students')
                    // ->searchable(false) // Disable the search input
                    ->relationship('students', 'fName'), // Keep this if the pivot table exists
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
                  ->columns([
                    TextColumn::make('name')
                        ->label('Name'),
                    TextColumn::make('email')
                        ->label('Email'),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
