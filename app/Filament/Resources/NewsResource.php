<?php

namespace App\Filament\Resources;
use Filament\Forms\Components\MarkdownEditor;
use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use App\Models\Category;  // Import Category Model
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use App\Models\Author;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\MultiSelect;


class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    public static function getNavigationGroup(): ?string
    {
        return 'News Management';
    }

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'News';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->required()
                    ->maxLength(1000),

                MarkdownEditor::make('body')
                    ->toolbarButtons([
                        'attachFiles',
                        'blockquote',
                        'bold',
                        'bulletList',
                        'codeBlock',
                        'heading',
                        'italic',
                        'link',
                        'orderedList',
                        'redo',
                        'strike',
                        'table',
                        'undo',
                    ]),

                MultiSelect::make('tags')
                    ->relationship('tags', 'name')
                    ->label('Tags')
                    ->required()
                    ->preload(),

                FileUpload::make('bg_image')
                    ->label('Background Image')
                    ->image()
                    ->directory('news_images'),

                FileUpload::make('news_logo')
                    ->label('News Logo')
                    ->image()
                    ->directory('news_logos'),

                Select::make('author_id')
                    ->label('Author')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->nullable()
                    ->preload()
                    ->required(),

                Select::make('rating_type')
                    ->label('Rating Type')
                    ->options([
                        'stars' => '1-5 Stars',
                        'emojis' => 'Emojis',
                    ])
                    ->default('stars')
                    ->required(),

                // Category Selection Field
                Select::make('category_id')
                    ->label('Category')
                    ->options(Category::all()->pluck('name', 'id'))
                    ->required()
                    ->relationship('category', 'name')
                    ->searchable()
                    ->placeholder('Select Category'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('author.name')->label('Author')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('description')->limit(50),
                Tables\Columns\TextColumn::make('category.name')->label('Category'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
