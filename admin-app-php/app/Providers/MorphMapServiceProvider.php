<?php
// app/Providers/MorphMapServiceProvider.php
namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class MorphMapServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Relation::enforceMorphMap([
            'lesson_task' => 'App\Models\LessonTask',
            'homework' => 'App\Models\Homework',
            // добавьте другие модели по мере необходимости
        ]);
    }
}
