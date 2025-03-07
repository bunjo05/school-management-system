<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\FeeCategory;
use App\Models\FeeSubCategory;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FeeSubCategoryResource\Pages;
use App\Filament\Resources\FeeSubCategoryResource\RelationManagers;

class FeeSubCategoryResource extends Resource
{
    protected static ?string $model = FeeSubCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Fees';

    protected static ?int $navigationSort = 2; // Sort within the group

    public static function canAccess(): bool
    {
        $admin = Auth::user();

        return $admin && in_array($admin->role_id, [1, 2]);

    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('fee_category_id')
                    ->relationship('fee_category', 'name')
                    ->label('Select Category')
                    ->options(FeeCategory::all()->pluck('name', 'id')),
                TextInput::make('name')
                    ->label('Name'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fee_category.name')
                    ->label('Category Name'),
                TextColumn::make('name')
                    ->label('Sub Category Name')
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
            'index' => Pages\ListFeeSubCategories::route('/'),
            'create' => Pages\CreateFeeSubCategory::route('/create'),
            'edit' => Pages\EditFeeSubCategory::route('/{record}/edit'),
        ];
    }
}
