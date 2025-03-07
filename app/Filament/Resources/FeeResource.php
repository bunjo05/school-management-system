<?php

namespace App\Filament\Resources;

use App\Models\Fee;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\FeeCategory;
use App\Models\FeeSubcategory;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\CheckboxList;
use App\Filament\Resources\FeeResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FeeResource\RelationManagers;

class FeeResource extends Resource
{
    protected static ?string $model = Fee::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Fees';

    protected static ?int $navigationSort = 3; // Sort within the group

    public static function canAccess(): bool
    {
        $admin = Auth::user();

        return $admin && in_array($admin->role_id, [1, 2, 5]);

    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('fee_category_id')
                    ->relationship('fee_category', 'name')
                    ->label('Select Category')
                    ->options(FeeCategory::all()->pluck('name', 'id'))
                    ->reactive() // Makes this field reactive to update fee_subcategory
                    ->afterStateUpdated(function (callable $set, $state) {
                        // Reset fee_subcategory_id when fee_category_id changes
                        $set('fee_subcategory_id', null);
                    }),

                Select::make('fee_subcategory_id')
                    ->label('Select SubCategory')
                    ->options(function (callable $get) {
                        $feeCategoryId = $get('fee_category_id');
                        // Fetch the subcategories only if they exist for the selected category
                        $subcategories = FeeSubcategory::where('fee_category_id', $feeCategoryId)->pluck('name', 'id');
                        return $subcategories;
                    })
                    ->reactive() // Updates subcategory field dynamically
                    ->disabled(fn ($get) => !$get('fee_category_id')) // Disable if no category is selected
                    ->nullable() // Make this field nullable
                    ->hidden(function (callable $get) {
                        // Hide fee_subcategory_id field if no subcategories exist for the selected category
                        $feeCategoryId = $get('fee_category_id');
                        return FeeSubcategory::where('fee_category_id', $feeCategoryId)->count() === 0;
                    }),

                TextInput::make('amount')
                    ->label('Amount (UGX)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fee_category.name'),
                TextColumn::make('fee_subcategory.name'),
                TextColumn::make('amount')
                ->getStateUsing(function ($record) {
                    return number_format($record->amount); // Format the amount for display
                }),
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
            'index' => Pages\ListFees::route('/'),
            'create' => Pages\CreateFee::route('/create'),
            'edit' => Pages\EditFee::route('/{record}/edit'),
        ];
    }
}
