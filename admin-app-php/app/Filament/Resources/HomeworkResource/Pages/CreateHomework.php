<?php

namespace App\Filament\Resources\HomeworkResource\Pages;

use App\Filament\Resources\HomeworkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHomework extends CreateRecord
{
    protected static string $resource = HomeworkResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Домашнее задание успешно создано';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('Создать')
                ->icon('heroicon-o-plus'),

            $this->getCreateAnotherFormAction()
                ->label('Создать и добавить еще')
                ->icon('heroicon-o-plus-circle'),

            $this->getCancelFormAction()
                ->label('Отмена')
                ->icon('heroicon-o-x-mark'),
        ];
    }
}
