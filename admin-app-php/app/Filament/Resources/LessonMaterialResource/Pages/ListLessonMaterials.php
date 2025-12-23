<?php

namespace App\Filament\Resources\LessonMaterialResource\Pages;

use App\Filament\Resources\LessonMaterialResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLessonMaterials extends ListRecords
{
    protected static string $resource = LessonMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
