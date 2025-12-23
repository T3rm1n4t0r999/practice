<?php

namespace App\Filament\Resources\TaskQuestionResource\Pages;

use App\Filament\Resources\TaskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTaskQuestion extends ViewRecord
{
    protected static string $resource = TaskQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('back_to_task')
                ->label('К заданию')
                ->url(fn () => \App\Filament\Resources\LessonTaskResource::getUrl('view', ['record' => $this->record->task_id]))
                ->icon('heroicon-o-arrow-left'),
        ];
    }

    protected function afterFill(): void
    {

    }
}
