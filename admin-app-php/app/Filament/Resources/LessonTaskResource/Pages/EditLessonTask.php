<?php

namespace App\Filament\Resources\LessonTaskResource\Pages;

use App\Filament\Resources\LessonTaskResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLessonTask extends EditRecord
{
    protected static string $resource = LessonTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
