<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Repeater;

class OptionsRepeater extends Repeater
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->afterStateHydrated(function (OptionsRepeater $component, $state) {
            $record = $component->getRecord();

            if ($record && $record->options) {
                $options = $record->options;
                $formatted = [];

                foreach ($options as $key => $value) {
                    $formatted[] = [
                        'key' => $key,
                        'value' => $value
                    ];
                }

                $component->state($formatted);
            }
        });
    }
}
