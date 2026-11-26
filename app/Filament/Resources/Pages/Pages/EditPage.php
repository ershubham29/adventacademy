<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('View page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn () => $this->record->url())
                ->openUrlInNewTab(),
            Action::make('copyToHindi')
                ->label('Copy English sections to Hindi')
                ->icon('heroicon-o-language')
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription(fn () => filled(data_get($this->record->translations, 'hi.blocks'))
                    ? 'This replaces the current Hindi sections with a copy of the saved English sections. Save any unsaved changes first.'
                    : 'Copies the saved English sections into the Hindi tab so you only need to translate the text.')
                ->action(function () {
                    $translations = $this->record->translations ?? [];
                    $translations['hi']['blocks'] = $this->record->blocks;
                    $this->record->update(['translations' => $translations]);
                    $this->fillForm();

                    Notification::make()->success()->title('Copied. Open the Hindi tab to translate.')->send();
                }),
            DeleteAction::make()->hidden(fn () => $this->record->is_home),
        ];
    }
}
