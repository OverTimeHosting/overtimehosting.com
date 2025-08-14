<?php

namespace App\Filament\Resources;

use App\Models\Tag;
use App\Models\Work;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Filament\Resources\WorkResource\Pages;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\MarkdownEditor;


class WorkResource extends Resource
{
    protected static ?string $model = Work::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Forms\Form
    {
        return $form
            ->schema([
                Wizard::make([
                    Wizard\Step::make('General Information')
                        ->schema([
                            FileUpload::make('image')
                                ->label('Image')
                                ->image() // Restricts file selection to images
                                ->directory('works') // Saves images to the "works" folder in storage/app/public
                                ->required() // Ensures the field is not left blank
                                ->disk('public') // Ensure the disk matches the storage configuration
                                ->imageEditor(),
                            TextInput::make('title')
                                ->label('Title')
                                ->required(),
                            TextInput::make('link')
                                ->label('Link')
                                ->url()
                                ->nullable(),
                            Textarea::make('description')
                                ->label('Description')
                                ->required(),
                            Select::make('tag_id')
                                ->label('Tag')
                                ->options(Tag::all()->pluck('name', 'id'))
                                ->searchable()
                                ->required(),
                        ]),
                    Wizard\Step::make('Content')
                        ->schema([
                            Builder::make('body')
                                ->label('Body')
                                ->blocks([
                                    Builder\Block::make('text')
                                        ->label('Text')
                                        ->schema([
                                            MarkdownEditor::make('content')
                                                ->label('Text Content')
                                        ]),
                                    Builder\Block::make('image')
                                        ->label('Image')
                                        ->schema([
                                            FileUpload::make('image')
                                                ->label('Upload Image')
                                                ->imageEditor(),
                                            TextInput::make('caption')
                                                ->label('Caption')
                                                ->nullable(),
                                        ]),
                                ]),
                        ]),
                ])
                ->columnSpan('full'),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable()->label('ID'),
                TextColumn::make('name')->sortable()->searchable()->label('Name'),
                TextColumn::make('email')->sortable()->searchable()->label('Email'),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('M d, Y H:i:s')
                    ->sortable(),
            ])
            ->filters([]);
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
            'index' => Pages\ListWorks::route('/'),
            'create' => Pages\CreateWork::route('/create'),
            'edit' => Pages\EditWork::route('/{record}/edit'),
        ];
    }

}
