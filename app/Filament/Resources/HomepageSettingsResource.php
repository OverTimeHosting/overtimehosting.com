<?php

namespace App\Filament\Resources;

use App\Models\HomepageSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages;
use Filament\Resources\Resource;
use App\Filament\Resources\HomepageSettingsResource\Pages\EditHomepageSettings;

class HomepageSettingsResource extends Resource
{
    protected static ?string $model = HomepageSettings::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    protected static ?string $navigationGroup = 'Website Settings';

    protected static ?string $navigationLabel = 'Homepage';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Toggle::make('show_news_section')
                    ->label('Show News Section')
                    ->default(true)
                    ->required(),

                Forms\Components\Toggle::make('show_team_members_section')
                    ->label('Show Team Members Section')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'edit' => EditHomepageSettings::route('/{record}/edit'),
        ];
    }

    public static function getNavigationUrl(): string
    {
        // Redirect navigation directly to the edit page for the single settings record
        $settings = HomepageSettings::first();
        return static::getUrl('edit', ['record' => $settings?->id]);
    }
}
