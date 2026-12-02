<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WeekCashResource\Pages;
use App\Models\WeekCash;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WeekCashResource extends Resource
{
    protected static ?string $model = WeekCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Cash week';

    protected static ?string $modelLabel = 'Cash Flow Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week of'),
                Forms\Components\TextInput::make('expect_in')->label('Expected in')->numeric(),
                Forms\Components\TextInput::make('expect_out')->label('Expected out')->numeric(),
                Forms\Components\Textarea::make('actual_note')->label('What happened')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week of')->date()->sortable(),
                Tables\Columns\TextColumn::make('expect_in')->label('Expected in')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expect_out')->label('Expected out')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('actual_note')->label('What happened')->limit(40)->toggleable(),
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
