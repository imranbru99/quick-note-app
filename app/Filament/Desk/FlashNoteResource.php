<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FlashNoteResource\Pages;
use App\Models\FlashNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FlashNoteResource extends Resource
{
    protected static ?string $model = FlashNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Quick';

    protected static ?string $modelLabel = 'Quick Note App';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('line')->label('Line')->required()->maxLength(180),
                Forms\Components\Textarea::make('body')->label('Rest')->rows(4)->columnSpanFull(),
                Forms\Components\Select::make('device')->label('Device')->options(['phone' => 'Phone', 'laptop' => 'Laptop', 'paper' => 'Paper'])->required(),
                Forms\Components\Toggle::make('scratch')->label('Scratch'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('line')->label('Line')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('body')->label('Rest')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('device')->label('Device')->badge()->searchable(),
                Tables\Columns\IconColumn::make('scratch')->label('Scratch')->boolean(),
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
