<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MoneyMoveResource\Pages;
use App\Models\MoneyMove;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MoneyMoveResource extends Resource
{
    protected static ?string $model = MoneyMove::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationLabel = 'Money';

    protected static ?string $modelLabel = 'Money Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Select::make('direction')->label('Direction')->options(['in' => 'In', 'out' => 'Out'])->required(),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('pot')->label('Pot')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\TextInput::make('balance_guess')->label('Balance you believe')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('direction')->label('Direction')->badge()->searchable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pot')->label('Pot')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('balance_guess')->label('Balance you believe')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
