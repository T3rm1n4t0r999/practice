<?php

namespace App\Providers;

use App\Models\Question;
use App\Observers\QuestionObserver;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Question::observe(QuestionObserver::class);
        Relation::enforceMorphMap([
            'lesson_task' => 'App\Models\LessonTask',
            'homework' => 'App\Models\Homework',
            // добавьте другие модели по мере необходимости
        ]);
    }
}
