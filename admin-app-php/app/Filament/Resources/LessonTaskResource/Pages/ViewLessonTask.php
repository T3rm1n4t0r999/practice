<?php

namespace App\Filament\Resources\LessonTaskResource\Pages;

use App\Filament\Resources\LessonTaskResource;
use App\Filament\Resources\LessonResource;
use App\Filament\Resources\QuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLessonTask extends ViewRecord
{
    protected static string $resource = LessonTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('questions')
                ->label('Вопросы задания')
                ->url(fn () => QuestionResource::getUrl('index', ['task_id' => $this->record->id]))
                ->icon('heroicon-o-question-mark-circle'),
            Actions\Action::make('back_to_lesson')
                ->label('К уроку')
                ->url(fn () => LessonResource::getUrl('view', ['record' => $this->record->lesson_id]))
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
