<?php

namespace App\Filament\Resources\ModuleResource\Pages;

use App\Filament\Resources\ModuleResource;
use App\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewModule extends ViewRecord
{
    protected static string $resource = ModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('lessons')
                ->label('Уроки модуля')
                ->url(fn () => LessonResource::getUrl('index', ['module_id' => $this->record->id]))
                ->icon('heroicon-o-book-open'),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ModuleResource\Widgets\ModuleStatsWidget::class,
        ];
    }
}
