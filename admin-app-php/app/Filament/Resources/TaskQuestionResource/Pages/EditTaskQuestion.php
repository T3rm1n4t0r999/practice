<?php

namespace App\Filament\Resources\TaskQuestionResource\Pages;

use App\Filament\Resources\TaskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTaskQuestion extends EditRecord
{
    protected static string $resource = TaskQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterFill(): void
    {

    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $data;
    }
}
