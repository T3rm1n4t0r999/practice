<?php

namespace App\Observers;

use App\Models\Question;

class QuestionObserver
{
    /**
     * Обработка после создания вопроса
     */
    public function created(Question $question): void
    {
        $this->updateParentMaxScore($question);
    }

    /**
     * Обработка после обновления вопроса
     */
    public function updated(Question $question): void
    {
        // Если изменились points или questionable связь
        if ($question->isDirty(['points', 'questionable_id', 'questionable_type'])) {
            $this->updateParentMaxScore($question);

            // Если изменилась связь, обновляем и старый родитель
            if ($question->isDirty(['questionable_id', 'questionable_type'])) {
                $this->updateOldParentMaxScore($question);
            }
        }
    }

    /**
     * Обработка после удаления вопроса
     */
    public function deleted(Question $question): void
    {
        $this->updateParentMaxScore($question);
    }

    /**
     * Обработка после восстановления вопроса
     */
    public function restored(Question $question): void
    {
        $this->updateParentMaxScore($question);
    }

    /**
     * Обновить max_score родительской сущности
     */
    private function updateParentMaxScore(Question $question): void
    {
        if ($question->questionable_type === 'lesson_task' && $question->questionable_id) {
            $lessonTask = \App\Models\LessonTask::find($question->questionable_id);
            if ($lessonTask) {
                $lessonTask->updateMaxScore();
            }
        }

        // Добавьте другие типы если нужно (Homework и т.д.)
    }

    /**
     * Обновить max_score старого родителя при изменении связи
     */
    private function updateOldParentMaxScore(Question $question): void
    {
        $originalType = $question->getOriginal('questionable_type');
        $originalId = $question->getOriginal('questionable_id');

        if ($originalType === 'lesson_task' && $originalId) {
            $oldLessonTask = \App\Models\LessonTask::find($originalId);
            if ($oldLessonTask) {
                $oldLessonTask->updateMaxScore();
            }
        }

        // Добавьте другие типы если нужно
    }
}
