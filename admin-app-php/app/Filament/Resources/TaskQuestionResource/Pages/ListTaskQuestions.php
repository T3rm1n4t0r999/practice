<?php

namespace App\Filament\Resources\TaskQuestionResource\Pages;

use App\Filament\Resources\TaskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTaskQuestions extends ListRecords
{
    protected static string $resource = TaskQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
