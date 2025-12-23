<?php

namespace App\Filament\Resources\LessonTaskResource\Pages;

use App\Filament\Resources\LessonTaskResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLessonTasks extends ListRecords
{
    protected static string $resource = LessonTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
