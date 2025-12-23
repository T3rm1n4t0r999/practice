<?php

namespace App\Filament\Resources\LessonMaterialResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;
use App\Models\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class FilesRelationManager extends RelationManager
{
    protected static string $relationship = 'files';

    protected static ?string $title = 'Прикрепленные файлы';

    protected static ?string $modelLabel = 'файл';

    protected static ?string $pluralModelLabel = 'файлы';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('file_upload')
                    ->label('Файл')
                    ->required()
                    ->preserveFilenames()
                    ->disk('public')
                    ->directory('materials/relation-files')
                    ->acceptedFileTypes([
                        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
                        'video/mp4', 'video/mov', 'video/avi',
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->maxSize(102400)
                    ->moveFiles()
                    ->helperText('Перетащите файл или нажмите для выбора')
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        if ($state instanceof TemporaryUploadedFile) {
                            $set('name', $state->getClientOriginalName());
                        }
                    }),

                Forms\Components\TextInput::make('name')
                    ->label('Название файла')
                    ->required()
                    ->maxLength(255)
                    ->default('Файл'),

                // Скрытые поля для автоматического заполнения
                Forms\Components\Hidden::make('path'),
                Forms\Components\Hidden::make('size'),
                Forms\Components\Hidden::make('mime_type'),
                Forms\Components\Hidden::make('extension'),
                Forms\Components\Hidden::make('disk')->default('public'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn ($record) => $record?->name ?? 'Нет названия'),

                Tables\Columns\TextColumn::make('human_size')
                    ->label('Размер')
                    ->sortable()
                    ->alignCenter()
                    ->getStateUsing(fn ($record) => $record?->human_size ?? '0 B'),

                Tables\Columns\TextColumn::make('mime_type')
                    ->label('Тип')
                    ->formatStateUsing(fn ($state, $record) => $this->getFileTypeLabel($state, $record))
                    ->badge()
                    ->color(fn ($state, $record) => $this->getFileTypeColor($state, $record)),

                Tables\Columns\TextColumn::make('extension')
                    ->label('Расширение')
                    ->badge()
                    ->alignCenter(),

                Tables\Columns\ImageColumn::make('url')
                    ->label('Превью')
                    ->size(60)
                    ->getStateUsing(fn ($record) => $record?->url ?? '')
                    ->visible(fn ($record) => $record && $record->is_image),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Загружен')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make('add_file')
                    ->label('Добавить файл')
                    ->mutateFormDataUsing(function (array $data): array {
                        return $this->processFileData($data);
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Скачать')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => $record?->url ?? '#')
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record && !empty($record->url)),

                Tables\Actions\Action::make('preview')
                    ->label('Просмотр')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => $record?->url ?? '#')
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record && ($record->is_image || $record->is_pdf)),

                Tables\Actions\EditAction::make('edit')
                    ->mutateFormDataUsing(function (array $data): array {
                        return $this->processFileData($data, true);
                    }),

                Tables\Actions\DeleteAction::make('delete')
                    ->before(function (?File $record) {
                        if ($record && $record->path) {
                            Storage::disk($record->disk)->delete($record->path);
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function ($records) {
                            foreach ($records as $record) {
                                if ($record && $record->path) {
                                    Storage::disk($record->disk)->delete($record->path);
                                }
                            }
                        }),
                ]),
            ]);
    }

    /**
     * Обработка данных файла перед сохранением
     */
    private function processFileData(array $data, bool $isUpdate = false): array
    {
        $uploadedFile = $data['file_upload'] ?? null;

        if ($uploadedFile instanceof TemporaryUploadedFile) {
            $path = $uploadedFile->store('materials/relation-files', 'public');

            $data['path'] = $path;
            $data['size'] = $uploadedFile->getSize();
            $data['mime_type'] = $uploadedFile->getMimeType();
            $data['extension'] = $uploadedFile->getClientOriginalExtension();
            $data['disk'] = 'public';

            if (empty($data['name']) || $data['name'] === 'Файл') {
                $data['name'] = $uploadedFile->getClientOriginalName();
            }
        }
        else if (is_string($uploadedFile)) {
            $data['path'] = $uploadedFile;

            if (Storage::disk('public')->exists($uploadedFile)) {
                if (empty($data['size'])) {
                    $data['size'] = Storage::disk('public')->size($uploadedFile);
                }
                if (empty($data['mime_type'])) {
                    $data['mime_type'] = Storage::disk('public')->mimeType($uploadedFile);
                }
                if (empty($data['extension'])) {
                    $data['extension'] = pathinfo($uploadedFile, PATHINFO_EXTENSION);
                }
            }
        }

        unset($data['file_upload']);

        return $data;
    }

    private function getFileTypeLabel(?string $mimeType, ?File $record): string
    {
        if (!$mimeType) {
            return '📎 Файл';
        }

        return match(true) {
            str_starts_with($mimeType, 'image/') => '🖼️ Изображение',
            str_starts_with($mimeType, 'video/') => '🎥 Видео',
            $mimeType === 'application/pdf' => '📄 PDF',
            str_contains($mimeType, 'word') => '📝 Документ',
            default => '📎 Файл'
        };
    }

    private function getFileTypeColor(?string $mimeType, ?File $record): string
    {
        if (!$mimeType) {
            return 'gray';
        }

        return match(true) {
            str_starts_with($mimeType, 'image/') => 'success',
            str_starts_with($mimeType, 'video/') => 'purple',
            $mimeType === 'application/pdf' => 'danger',
            str_contains($mimeType, 'word') => 'info',
            default => 'gray'
        };
    }
}
