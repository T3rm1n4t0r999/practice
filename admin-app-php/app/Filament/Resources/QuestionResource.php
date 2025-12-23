<?php
// app/Filament/Resources/QuestionResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Question;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'Учебные материалы';

    protected static ?string $label = 'Вопрос';

    protected static ?string $pluralLabel = 'Вопросы';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\Select::make('questionable_type')
                            ->label('Тип сущности')
                            ->options([
                                'lesson_task' => 'Задание урока',
                                'homework' => 'Домашняя работа',
                                'training' => 'Тренажер',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('questionable_id', null)),

                        Forms\Components\Select::make('questionable_id')
                            ->label('Сущность')
                            ->options(function ($get) {
                                $type = $get('questionable_type');
                                if (!$type) {
                                    return [];
                                }

                                return match($type) {
                                    'lesson_task' => \App\Models\LessonTask::query()
                                        ->with('lesson.module.course')
                                        ->get()
                                        ->mapWithKeys(fn ($task) => [
                                            $task->id => "{$task->lesson->module->course->title} → {$task->lesson->module->title} → {$task->lesson->title} → {$task->title}"
                                        ]),
                                    'homework' => \App\Models\Homework::query()
                                        ->get()
                                        ->mapWithKeys(fn ($homework) => [$homework->id => $homework->title]),
                                    'training' => \App\Models\Training::query()
                                        ->get()
                                        ->mapWithKeys(fn ($training) => [$training->id => $training->title]),
                                    default => []
                                };
                            })
                            ->searchable()
                            ->preload()
                            ->required(fn ($get) => !empty($get('questionable_type')))
                            ->disabled(fn ($get) => empty($get('questionable_type'))),

                        Forms\Components\Textarea::make('question')
                            ->label('Текст вопроса')
                            ->required()
                            ->columnSpanFull()
                            ->rows(3),

                        Forms\Components\Select::make('question_type')
                            ->label('Тип вопроса')
                            ->options([
                                'single_choice' => 'Один вариант',
                                'multiple_choice' => 'Несколько вариантов',
                                'text' => 'Текстовый ответ',
                                'code' => 'Код',
                                'file' => 'Файл',
                            ])
                            ->required()
                            ->reactive(),
                    ])->columns(2),

                Forms\Components\Section::make('Баллы и порядок')
                    ->schema([
                        Forms\Components\TextInput::make('points')
                            ->label('Баллы за вопрос')
                            ->numeric()
                            ->default(1)
                            ->minValue(0)
                            ->required(),

                        Forms\Components\TextInput::make('order')
                            ->label('Порядковый номер')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(2),

                // СЕКЦИЯ ДЛЯ ВАРИАНТОВ ОТВЕТОВ - ПРОСТАЯ ВЕРСИЯ
                Forms\Components\Section::make('Варианты ответов')
                    ->schema([
                        Forms\Components\Repeater::make('options')
                            ->label('')
                            ->schema([
                                Forms\Components\TextInput::make('key')
                                    ->label('Ключ')
                                    ->placeholder('A, B, C, D...')
                                    ->required()
                                    ->maxLength(5)
                                    ->disabled(fn ($operation) => $operation === 'view')
                                    ->columnSpan(1),

                                Forms\Components\Textarea::make('value')
                                    ->label('Текст варианта')
                                    ->required()
                                    ->rows(2)
                                    ->placeholder('Текст варианта ответа...')
                                    ->disabled(fn ($operation) => $operation === 'view')
                                    ->columnSpan(2),
                            ])
                            ->columns(3)
                            ->itemLabel(fn (array $state): ?string =>
                            isset($state['key'], $state['value'])
                                ? "{$state['key']}: {$state['value']}"
                                : 'Новый вариант'
                            )
                            ->defaultItems(0)
                            ->addActionLabel('Добавить вариант ответа')
                            ->visible(fn (callable $get) => in_array($get('question_type'), ['single_choice', 'multiple_choice']))
                            ->columnSpanFull()
                            ->helperText('Для вопросов с выбором ответа добавьте варианты. Используйте ключи A, B, C, D...')
                            ->reorderable(),

                        Forms\Components\TagsInput::make('correct_answers')
                            ->label('Правильные ответы')
                            ->placeholder('Введите ключи правильных ответов (A, B, C...)')
                            ->visible(fn ($get) => in_array($get('question_type'), ['single_choice', 'multiple_choice']))
                            ->helperText('Для одного варианта - один ключ, для нескольких - через запятую'),
                    ]),

                Forms\Components\Section::make('Текстовые ответы')
                    ->description('Для типов "Текстовый ответ" и "Код"')
                    ->schema([
                        Forms\Components\Textarea::make('correct_answers')
                            ->label('Правильный ответ')
                            ->rows(3)
                            ->visible(fn ($get) => in_array($get('question_type'), ['text'])),

                        Forms\Components\Textarea::make('correct_answers')
                            ->label('Пример правильного кода')
                            ->rows(5)
                            ->visible(fn ($get) => in_array($get('question_type'), ['code']))
                            ->helperText('Для проверки кода можно указать несколько вариантов через запятую'),
                    ]),

                Forms\Components\Section::make('Дополнительная информация')
                    ->schema([
                        Forms\Components\Textarea::make('explanation')
                            ->label('Объяснение ответа')
                            ->rows(3)
                            ->columnSpanFull()
                            ->helperText('Появится студенту после завершения задания'),

                        Forms\Components\KeyValue::make('metadata')
                            ->label('Метаданные')
                            ->addable(false)
                            ->deletable(false)
                            ->helperText('Дополнительные технические данные'),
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
                    ->searchable(),

                Tables\Columns\TextColumn::make('question')
                    ->label('Вопрос')
                    ->limit(80)
                    ->searchable()
                    ->tooltip(fn (Question $record): string => $record->question),

                Tables\Columns\BadgeColumn::make('question_type')
                    ->label('Тип')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'single_choice' => 'Один вариант',
                        'multiple_choice' => 'Несколько вариантов',
                        'text' => 'Текст',
                        'code' => 'Код',
                        'file' => 'Файл',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'single_choice',
                        'success' => 'multiple_choice',
                        'warning' => 'text',
                        'danger' => 'code',
                        'gray' => 'file',
                    ]),

                Tables\Columns\BadgeColumn::make('questionable_type')
                    ->label('Сущность')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'lesson_task' => 'Урок',
                        'homework' => 'Домашняя работа',
                        'training' => 'Тренажер',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'lesson_task',
                        'success' => 'homework',
                        'warning' => 'training',
                    ]),

                Tables\Columns\TextColumn::make('questionable.title')
                    ->label('Название сущности')
                    ->limit(30)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('points')
                    ->label('Баллы')
                    ->sortable()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('order')
                    ->label('Порядок')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлен')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('question_type')
                    ->label('Тип вопроса')
                    ->options([
                        'single_choice' => 'Один вариант',
                        'multiple_choice' => 'Несколько вариантов',
                        'text' => 'Текстовый ответ',
                        'code' => 'Код',
                        'file' => 'Файл',
                    ]),

                Tables\Filters\SelectFilter::make('questionable_type')
                    ->label('Тип сущности')
                    ->options([
                        'lesson_task' => 'Задание урока',
                        'homework' => 'Домашняя работа',
                        'training' => 'Тренажер',
                    ]),

                Tables\Filters\Filter::make('questionable_id')
                    ->label('Конкретное задание')
                    ->form([
                        Forms\Components\Select::make('questionable_type')
                            ->label('Тип сущности')
                            ->options([
                                'lesson_task' => 'Задание урока',
                            ])
                            ->default('lesson_task'),
                        Forms\Components\Select::make('questionable_id')
                            ->label('Задание')
                            ->options(fn ($get) =>
                            $get('questionable_type') === 'lesson_task'
                                ? \App\Models\LessonTask::query()
                                ->with('lesson')
                                ->get()
                                ->mapWithKeys(fn ($task) => [
                                    $task->id => "{$task->lesson->title} → {$task->title}"
                                ])
                                : []
                            )
                            ->searchable()
                            ->preload(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (!empty($data['questionable_type']) && !empty($data['questionable_id'])) {
                            return $query->where('questionable_type', $data['questionable_type'])
                                ->where('questionable_id', $data['questionable_id']);
                        }

                        return $query;
                    }),

                Tables\Filters\Filter::make('has_points')
                    ->label('С баллами')
                    ->query(fn (Builder $query) => $query->where('points', '>', 0)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->iconButton(),
                Tables\Actions\EditAction::make()
                    ->iconButton(),
                Tables\Actions\DeleteAction::make()
                    ->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'view' => Pages\ViewQuestion::route('/{record}'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }


    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();


        if (request()->has('tableFilters')) {
            $filters = request()->get('tableFilters', []);

            if (isset($filters['questionable_type']['value']) && isset($filters['questionable_id']['value'])) {
                $query->where('questionable_type', $filters['questionable_type']['value'])
                    ->where('questionable_id', $filters['questionable_id']['value']);
            }
        }

        return $query;
    }
}
