<?php

namespace App\Filament\Resources\HomeworkResource\Pages;

use App\Filament\Resources\HomeworkResource;
use Filament\Actions;
use Filament\Infolists\Components;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewHomework extends ViewRecord
{
    protected static string $resource = HomeworkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->color('primary'),
            Actions\DeleteAction::make()
                ->color('danger'),
            Actions\Action::make('manage_students')
                ->label('Управление студентами')
                ->url(fn () => HomeworkResource::getUrl('edit', ['record' => $this->record->id]) . '?activeRelationManager=0')
                ->color('success')
                ->icon('heroicon-o-user-group'),
        ];
    }
}
