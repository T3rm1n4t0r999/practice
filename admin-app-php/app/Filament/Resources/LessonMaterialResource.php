<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonMaterialResource\Pages;
use App\Filament\Resources\LessonMaterialResource\RelationManagers;
use App\Models\LessonMaterial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\File;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class LessonMaterialResource extends Resource
{
    protected static ?string $model = LessonMaterial::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Материалы уроков';

    protected static ?string $modelLabel = 'Материал урока';

    protected static ?string $pluralModelLabel = 'Материалы уроков';

    protected static ?string $navigationGroup = 'Обучение';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        // ... существующие поля без изменений ...
                    ])->columns(2),

                Forms\Components\Section::make('Содержание')
                    ->schema([
                        Forms\Components\RichEditor::make('content')
                            ->label('Текстовое содержание')
                            ->columnSpanFull()
                            ->fileAttachmentsDirectory('lesson-materials')
                            ->toolbarButtons([
                                'blockquote', 'bold', 'bulletList', 'codeBlock', 'h2', 'h3',
                                'italic', 'link', 'orderedList', 'redo', 'strike', 'underline', 'undo',
                            ])
                            ->hidden(fn (Forms\Get $get) => $get('material_type') === 'file_collection'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('lesson.title')
                    ->label('Урок')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->lesson->title),

                Tables\Columns\TextColumn::make('lesson.module.course.title')
                    ->label('Курс')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->title),

                Tables\Columns\BadgeColumn::make('material_type')
                    ->label('Тип')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'theory' => 'Теория',
                        'example' => 'Пример',
                        'reference' => 'Справочник',
                        'video_lesson' => 'Видеоурок',
                        'article' => 'Статья',
                        'file_collection' => 'Файлы',
                        default => $state,
                    })
                    ->colors([
                        'gray' => 'theory',
                        'blue' => 'example',
                        'green' => 'reference',
                        'purple' => 'video_lesson',
                        'orange' => 'article',
                        'red' => 'file_collection',
                    ])
                    ->icons([
                        'theory' => 'heroicon-o-book-open',
                        'example' => 'heroicon-o-light-bulb',
                        'reference' => 'heroicon-o-document-text',
                        'video_lesson' => 'heroicon-o-play',
                        'article' => 'heroicon-o-newspaper',
                        'file_collection' => 'heroicon-o-folder',
                    ]),

                Tables\Columns\IconColumn::make('has_files')
                    ->label('Файлы')
                    ->getStateUsing(fn ($record) => $record->files()->exists())
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('files_count')
                    ->label('Файлов')
                    ->counts('files')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color(fn ($state) => match(true) {
                        $state == 0 => 'gray',
                        $state <= 3 => 'success',
                        $state <= 10 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('order')
                    ->label('Порядок')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('material_type')
                    ->label('Тип материала')
                    ->options([
                        'theory' => 'Теория',
                        'example' => 'Пример',
                        'reference' => 'Справочник',
                        'video_lesson' => 'Видеоурок',
                        'article' => 'Статья',
                        'file_collection' => 'Коллекция файлов',
                    ]),

                Tables\Filters\SelectFilter::make('lesson_id')
                    ->label('Урок')
                    ->relationship('lesson', 'title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('has_files')
                    ->label('С файлами')
                    ->query(fn (Builder $query) => $query->whereHas('files')),

                Tables\Filters\Filter::make('no_files')
                    ->label('Без файлов')
                    ->query(fn (Builder $query) => $query->whereDoesntHave('files')),
            ])
            ->actions([
                Tables\Actions\Action::make('files')
                    ->label('Файлы')
                    ->icon('heroicon-o-paper-clip')
                    ->url(fn ($record) => static::getUrl('edit', ['record' => $record]) . '#files')
                    ->color('gray')
                    ->iconButton(),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order')
            ->emptyStateHeading('Нет материалов')
            ->emptyStateDescription('Создайте первый материал для уроков')
            ->emptyStateIcon('heroicon-o-document-text')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Создать материал')
                    ->icon('heroicon-o-plus'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\FilesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLessonMaterials::route('/'),
            'create' => Pages\CreateLessonMaterial::route('/create'),
            'edit' => Pages\EditLessonMaterial::route('/{record}/edit'),
            'view' => Pages\ViewLessonMaterial::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 0 ? 'success' : 'gray';
    }
}
