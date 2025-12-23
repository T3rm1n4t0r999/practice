<?php

namespace App\Filament\Resources\StudentHomeworkResource\Pages;

use App\Filament\Resources\StudentHomeworkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudentHomework extends ListRecords
{
    protected static string $resource = StudentHomeworkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Добавить доступ'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            StudentHomeworkResource\Widgets\StudentHomeworkStatsWidget::class,
        ];
    }
}
