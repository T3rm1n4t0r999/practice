<?php

namespace App\Filament\Resources\StudentCourseResource\Pages;

use App\Filament\Resources\StudentCourseResource;
use App\Filament\Resources\StudentResource;
use App\Filament\Resources\CourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentCourse extends ViewRecord
{
    protected static string $resource = StudentCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('back_to_student')
                ->label('К студенту')
                ->url(fn () => StudentResource::getUrl('view', ['record' => $this->record->student_id]))
                ->icon('heroicon-o-arrow-left'),
            Actions\Action::make('back_to_course')
                ->label('К курсу')
                ->url(fn () => CourseResource::getUrl('view', ['record' => $this->record->course_id]))
                ->icon('heroicon-o-academic-cap'),
        ];
    }
}
