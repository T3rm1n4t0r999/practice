<?php

namespace App\Filament\Resources\LessonResource\Pages;

use App\Filament\Resources\LessonResource;
use App\Filament\Resources\LessonMaterialResource;
use App\Filament\Resources\LessonTaskResource;
use App\Filament\Resources\StudentProgressResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLesson extends ViewRecord
{
    protected static string $resource = LessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('materials')
                ->label('Материалы урока')
                ->url(fn () => LessonMaterialResource::getUrl('index', ['lesson_id' => $this->record->id]))
                ->icon('heroicon-o-document-text'),
            Actions\Action::make('tasks')
                ->label('Задания урока')
                ->url(fn () => LessonTaskResource::getUrl('index', ['lesson_id' => $this->record->id]))
                ->icon('heroicon-o-clipboard-document-list'),
            Actions\Action::make('progress')
                ->label('Прогресс по уроку')
                ->url(fn () => StudentProgressResource::getUrl('index'))
                ->icon('heroicon-o-chart-bar'),
        ];
    }
}
