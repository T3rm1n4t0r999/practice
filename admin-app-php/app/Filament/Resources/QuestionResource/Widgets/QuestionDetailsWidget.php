<?php

namespace App\Filament\Resources\QuestionResource\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Model;

class QuestionDetailsWidget extends Widget
{
    protected static string $view = 'filament.resources.question-resource.widgets.question-details';

    public ?Model $record = null;

    protected function getViewData(): array
    {
        return [
            'question' => $this->record,
        ];
    }
}
