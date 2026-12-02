<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SermonNoteResource\Pages;
use App\Models\SermonNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SermonNoteResource extends Resource
{
    protected static ?string $model = SermonNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $navigationLabel = 'Sermons';

    protected static ?string $modelLabel = 'Sermon Notes App';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sermon_title')->label('Title')->required()->maxLength(180),
                Forms\Components\DatePicker::make('preached_on')->label('Preached'),
                Forms\Components\TextInput::make('scripture')->label('Text')->required()->maxLength(180),
                Forms\Components\TextInput::make('series_name')->label('Series')->required()->maxLength(180),
                Forms\Components\Toggle::make('landed')->label('Illustration landed'),
                Forms\Components\Select::make('voice')->label('Preacher')->options(['pastor' => 'Pastor', 'guest' => 'Guest', 'deacon' => 'Deacon'])->required(),
                Forms\Components\Textarea::make('outline')->label('Outline')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sermon_title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('preached_on')->label('Preached')->date()->sortable(),
                Tables\Columns\TextColumn::make('scripture')->label('Text')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('series_name')->label('Series')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('landed')->label('Illustration landed')->boolean(),
                Tables\Columns\TextColumn::make('voice')->label('Preacher')->badge()->searchable(),
                Tables\Columns\TextColumn::make('outline')->label('Outline')->limit(40)->toggleable(),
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
