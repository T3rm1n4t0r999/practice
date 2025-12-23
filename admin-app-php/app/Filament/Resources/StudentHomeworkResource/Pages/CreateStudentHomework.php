<?php

namespace App\Filament\Resources\StudentHomeworkResource\Pages;

use App\Filament\Resources\StudentHomeworkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentHomework extends CreateRecord
{
    protected static string $resource = StudentHomeworkResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Доступ к домашнему заданию успешно предоставлен';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('Предоставить доступ')
                ->icon('heroicon-o-check'),

            $this->getCreateAnotherFormAction()
                ->label('Предоставить доступ и добавить еще')
                ->icon('heroicon-o-plus-circle'),

            $this->getCancelFormAction()
                ->label('Отмена')
                ->icon('heroicon-o-x-mark'),
        ];
    }
}
