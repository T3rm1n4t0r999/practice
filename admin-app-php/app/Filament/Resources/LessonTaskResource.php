<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonTaskResource\Pages;
use App\Models\LessonTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LessonTaskResource extends Resource
{
    protected static ?string $model = LessonTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Задания уроков';

    protected static ?string $modelLabel = 'Задание урока';

    protected static ?string $pluralModelLabel = 'Задания уроков';

    protected static ?string $navigationGroup = 'Обучение';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\Select::make('lesson_id')
                            ->label('Урок')
                            ->relationship(
                                name: 'lesson',
                                titleAttribute: 'title',
                                modifyQueryUsing: fn (Builder $query) => $query->with('module.course')
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->module->course->title} → {$record->module->title} → {$record->title}")
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('title')
                            ->label('Название задания')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Описание задания')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('max_score')
                            ->label('Максимальный балл')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->readOnly()
                            ->helperText('Автоматически рассчитывается из суммы баллов вопросов'),

                        Forms\Components\Placeholder::make('questions_count')
                            ->label('Количество вопросов')
                            ->content(fn ($record) => $record ? $record->questions()->count() : '0'),

                        Forms\Components\Placeholder::make('total_points')
                            ->label('Сумма баллов вопросов')
                            ->content(fn ($record) => $record ? $record->total_points : '0'),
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
                    ->limit(30),

                Tables\Columns\TextColumn::make('lesson.module.course.title')
                    ->label('Курс')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название задания')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('description')
                    ->label('Описание')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('max_score')
                    ->label('Макс. балл')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color(fn ($state) => match(true) {
                        $state == 0 => 'gray',
                        $state <= 10 => 'success',
                        $state <= 20 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('questions_count')
                    ->label('Вопросы')
                    ->getStateUsing(fn ($record) => $record->questions()->count())
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'primary' : 'gray'),

                Tables\Columns\TextColumn::make('total_points')
                    ->label('Сумма баллов')
                    ->getStateUsing(fn ($record) => $record->total_points)
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('warning')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('student_progress_count')
                    ->label('Пройдено')
                    ->getStateUsing(fn ($record) => $record->studentProgress()->count())
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lesson_id')
                    ->label('Урок')
                    ->relationship('lesson', 'title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('has_questions')
                    ->label('С вопросами')
                    ->query(fn (Builder $query) => $query->whereHas('questions')),

                Tables\Filters\Filter::make('no_questions')
                    ->label('Без вопросов')
                    ->query(fn (Builder $query) => $query->whereDoesntHave('questions')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('questions')
                    ->label('Вопросы')
                    ->icon('heroicon-o-question-mark-circle')
                    ->url(fn ($record) => QuestionResource::getUrl('index', [
                        'tableFilters' => [
                            'questionable_type' => ['value' => 'lesson_task'],
                            'questionable_id' => ['value' => $record->id]
                        ]
                    ]))
                    ->color('success')
                    ->iconButton(),

                Tables\Actions\Action::make('progress')
                    ->label('Прогресс')
                    ->icon('heroicon-o-chart-bar')
                    ->url(fn ($record) => \App\Filament\Resources\StudentProgressResource::getUrl('index', [
                        'tableFilters[progressable_type][value]' => 'lesson_task',
                        'tableFilters[progressable_id][value]' => $record->id
                    ]))
                    ->color('info')
                    ->iconButton()
                    ->visible(fn ($record) => $record->studentProgress()->exists()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Нет заданий')
            ->emptyStateDescription('Создайте первое задание для уроков')
            ->emptyStateIcon('heroicon-o-clipboard-document-list')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Создать задание')
                    ->icon('heroicon-o-plus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLessonTasks::route('/'),
            'create' => Pages\CreateLessonTask::route('/create'),
            'edit' => Pages\EditLessonTask::route('/{record}/edit'),
            'view' => Pages\ViewLessonTask::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

}
