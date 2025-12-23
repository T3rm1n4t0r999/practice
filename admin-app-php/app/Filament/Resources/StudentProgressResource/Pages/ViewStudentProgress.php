<?php

namespace App\Filament\Resources\StudentProgressResource\Pages;

use App\Filament\Resources\StudentProgressResource;
use App\Filament\Resources\StudentResource;
use App\Filament\Resources\LessonTaskResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentProgress extends ViewRecord
{
    protected static string $resource = StudentProgressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('back_to_student')
                ->label('К студенту')
                ->url(fn () => StudentResource::getUrl('view', ['record' => $this->record->student_id]))
                ->icon('heroicon-o-arrow-left'),
            Actions\Action::make('view_task')
                ->label('К заданию')
                ->url(fn () => LessonTaskResource::getUrl('view', ['record' => $this->record->progressable_id]))
                ->icon('heroicon-o-clipboard-document-list'),
        ];
    }
}
