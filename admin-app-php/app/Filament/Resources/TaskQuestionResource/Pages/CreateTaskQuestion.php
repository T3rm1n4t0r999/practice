<?php

namespace App\Filament\Resources\TaskQuestionResource\Pages;

use App\Filament\Resources\TaskQuestionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTaskQuestion extends CreateRecord
{
    protected static string $resource = TaskQuestionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }
}
