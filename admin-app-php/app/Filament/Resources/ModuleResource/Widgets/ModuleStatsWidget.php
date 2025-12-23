<?php

namespace App\Filament\Resources\ModuleResource\Widgets;

use Filament\Widgets\Widget;

class ModuleStatsWidget extends Widget
{
    protected static string $view = 'filament.resources.module-resource.widgets.module-stats-widget';

    public $record;

    protected int | string | array $columnSpan = 'full';

    public function mount($record)
    {
        $this->record = $record;
    }
}
