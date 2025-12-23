<?php

namespace App\Filament\Resources\StudentHomeworkResource\Pages;

use App\Filament\Resources\StudentHomeworkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentHomework extends EditRecord
{
    protected static string $resource = StudentHomeworkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->color('danger'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Доступ к домашнему заданию успешно обновлен';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label('Сохранить изменения')
                ->icon('heroicon-o-check'),

            $this->getCancelFormAction()
                ->label('Отмена')
                ->icon('heroicon-o-x-mark'),
        ];
    }
}
