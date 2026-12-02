<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TaxSetAsideResource\Pages;
use App\Models\TaxSetAside;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TaxSetAsideResource extends Resource
{
    protected static ?string $model = TaxSetAside::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationLabel = 'Tax';

    protected static ?string $modelLabel = 'Tax Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('period')->label('Period')->required()->maxLength(180),
                Forms\Components\TextInput::make('set_aside')->label('Set aside')->numeric(),
                Forms\Components\Toggle::make('paid_in')->label('Paid in'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('period')->label('Period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('set_aside')->label('Set aside')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('paid_in')->label('Paid in')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
