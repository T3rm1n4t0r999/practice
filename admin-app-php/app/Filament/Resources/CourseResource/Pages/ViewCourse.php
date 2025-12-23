<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use App\Filament\Resources\ModuleResource;
use App\Filament\Resources\StudentCourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCourse extends ViewRecord
{
    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('modules')
                ->label('Модули курса')
                ->url(fn () => ModuleResource::getUrl('index', ['course_id' => $this->record->id]))
                ->icon('heroicon-o-squares-2x2'),
            Actions\Action::make('students')
                ->label('Студенты курса')
                ->url(fn () => StudentCourseResource::getUrl('index', ['course_id' => $this->record->id]))
                ->icon('heroicon-o-user-group'),
        ];
    }
}
