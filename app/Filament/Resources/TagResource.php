<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TagResource\Pages;
use App\Models\Tag;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\ColorPicker;


class TagResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Tags';

    protected static ?string $model = Tag::class;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required()
                ->label('Tag Name'),
            ColorPicker::make('color')
                ->label('Color (e.g., #FF5733)')
                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                ->required(),
            TextInput::make('boxicon')
                ->label('Boxicon (e.g., bx-heart)')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\ColorColumn::make('color')
                    ->label('Color')
                    ->sortable(),
                TextColumn::make('boxicon')
                    ->label('Icon')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('name')
            ->filters([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTags::route('/'),
            //'create' => Pages\CreateTag::route('/create'),
            //'edit' => Pages\EditTag::route('/{record}/edit'),
        ];
    }
}
