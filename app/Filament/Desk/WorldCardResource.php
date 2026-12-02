<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WorldCardResource\Pages;
use App\Models\WorldCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorldCardResource extends Resource
{
    protected static ?string $model = WorldCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Quiz';

    protected static ?string $modelLabel = 'World Religion Quiz';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('question_text')->label('Question')->required()->maxLength(180),
                Forms\Components\TextInput::make('tradition')->label('Tradition')->required()->maxLength(180),
                Forms\Components\TextInput::make('answer_line')->label('Answer')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
                Forms\Components\Select::make('age_band')->label('Age')->options(['youth' => 'Youth', 'adult' => 'Adult'])->required(),
                Forms\Components\Toggle::make('checked')->label('Checked'),
                Forms\Components\Textarea::make('explanation')->label('Explanation')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question_text')->label('Question')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('answer_line')->label('Answer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age_band')->label('Age')->badge()->searchable(),
                Tables\Columns\IconColumn::make('checked')->label('Checked')->boolean(),
                Tables\Columns\TextColumn::make('explanation')->label('Explanation')->limit(40)->toggleable(),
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
