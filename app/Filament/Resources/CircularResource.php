<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Classes;
use App\Models\Circular;
use Filament\Forms\Form;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\CircularResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CircularResource\RelationManagers;
use Filament\Forms\Components\MultiSelect;

class CircularResource extends Resource
{
    protected static ?string $model = Circular::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Others';

    protected static ?int $navigationSort = 1; // Sort within the group

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            MultiSelect::make('classes')
                ->relationship('classes', 'name')
                ->label('Classes')
                ->options(
                    Classes::whereDoesntHave('circulars') // Filter out classes that have circulars
                        ->pluck('name', 'id')
                )
                ->multiple()
                ->required(),
            TextInput::make('title')
                ->label('Title')
                ->required(),
            RichEditor::make('description')
                ->label('Circular Information')
                ->required()
                ->columnSpan('full')
                ->toolbarButtons([
                    'bold',
                    'bulletList',
                    'h2',
                    'h3',
                    'italic',
                    'orderedList',
                    'redo',
                    'underline',
                    'undo',
                ]),
        ]);
}


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TagsColumn::make('classes.name')
                    ->label('Classes')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable(),
                TextColumn::make('description')
                    ->limit(50)
                    ->html(),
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
            'index' => Pages\ListCirculars::route('/'),
            'create' => Pages\CreateCircular::route('/create'),
            'edit' => Pages\EditCircular::route('/{record}/edit'),
        ];
    }
}
