<?php

namespace App\Filament\Resources\LessonMaterialResource\Pages;

use App\Filament\Resources\LessonMaterialResource;
use App\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLessonMaterial extends ViewRecord
{
    protected static string $resource = LessonMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('back_to_lesson')
                ->label('К уроку')
                ->url(fn () => LessonResource::getUrl('view', ['record' => $this->record->lesson_id]))
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
