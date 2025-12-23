<?php

namespace App\Filament\Resources\LessonMaterialResource\Pages;

use App\Filament\Resources\LessonMaterialResource;
use App\Models\File;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditLessonMaterial extends EditRecord
{
    protected static string $resource = LessonMaterialResource::class;

    protected function afterSave(): void
    {
        /** @var \App\Models\LessonMaterial $material */
        $material = $this->record;

        // Сохраняем файлы из основной формы
        $this->saveFilesFromForm($material);
    }

    private function saveFilesFromForm($material): void
    {
        $formData = $this->form->getState();
        $uploadedFiles = $formData['uploaded_files'] ?? [];

        foreach ($uploadedFiles as $file) {
            if ($file instanceof TemporaryUploadedFile) {
                $path = $file->store('materials/main-files', 'public');

                File::create([
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'disk' => 'public',
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'extension' => $file->getClientOriginalExtension(),
                    'fileable_id' => $material->id,
                    'fileable_type' => 'lesson_material',
                ]);
            }
        }
    }
}
