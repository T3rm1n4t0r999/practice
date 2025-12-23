<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use App\Filament\Resources\StudentProgressResource;
use App\Filament\Resources\StudentCourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudent extends ViewRecord
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('progress')
                ->label('Прогресс')
                ->url(fn () => StudentProgressResource::getUrl('index', ['student_id' => $this->record->id]))
                ->icon('heroicon-o-chart-bar'),
            Actions\Action::make('courses')
                ->label('Курсы студента')
                ->url(fn () => StudentCourseResource::getUrl('index', ['student_id' => $this->record->id]))
                ->icon('heroicon-o-academic-cap'),
        ];
    }

    // Убираем виджеты пока что
    /*
    protected function getFooterWidgets(): array
    {
        return [
            StudentResource\Widgets\StudentStatsWidget::class,
        ];
    }
    */
}
