<?php

namespace App\Filament\Resources\HomepageSettingsResource\Pages;

use App\Filament\Resources\HomepageSettingsResource;
use Filament\Resources\Pages\EditRecord;
use App\Events\HomepageSettingsUpdated;


class EditHomepageSettings extends EditRecord
{
    protected static string $resource = HomepageSettingsResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect back to the edit page after saving
        return $this->getResource()::getNavigationUrl();
    }

    protected function afterSave(): void
    {
        // Broadcast updated settings
        $settings = $this->record->only(['show_news_section', 'show_team_members_section']);
        broadcast(new HomepageSettingsUpdated($settings));
    }

    public function getBreadcrumbs(): array
    {
        // Define breadcrumbs explicitly to avoid referencing the non-existent index route
        return [
            url('admin') => 'Dashboard', // Or another breadcrumb if necessary
            $this->getResource()::getNavigationUrl() => 'Homepage Settings',
        ];
    }

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return false; // Prevent this page from appearing in the main navigation
    }
}
