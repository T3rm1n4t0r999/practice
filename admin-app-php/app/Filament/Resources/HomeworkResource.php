<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomeworkResource\Pages;
use App\Filament\Resources\HomeworkResource\RelationManagers;
use App\Models\Homework;
use App\Models\LessonTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HomeworkResource extends Resource
{
    protected static ?string $model = Homework::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Учебные материалы';

    protected static ?string $navigationLabel = 'Домашние задания';

    protected static ?string $modelLabel = 'Домашнее задание';

    protected static ?string $pluralModelLabel = 'Домашние задания';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Название')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('task_id')
                            ->label('Задание урока')
                            ->relationship('task', 'title')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('max_score')
                            ->label('Максимальный балл')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->readOnly()
                            ->helperText('Автоматически рассчитывается из суммы баллов вопросов'),

                        Forms\Components\Placeholder::make('questions_count')
                            ->label('Количество вопросов')
                            ->content(fn ($record) => $record ? $record->questions()->count() : '0')
                            ->hidden(fn ($operation) => $operation === 'create'),

                        Forms\Components\Placeholder::make('total_points')
                            ->label('Сумма баллов вопросов')
                            ->content(fn ($record) => $record ? $record->questions()->sum('points') : '0')
                            ->hidden(fn ($operation) => $operation === 'create'),
                    ])->columns(2),

                Forms\Components\Section::make('Описание')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('Описание задания')
                            ->rows(3)
                            ->columnSpanFull(),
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
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('task.title')
                    ->label('Задание урока')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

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
                    ->getStateUsing(function ($record) {
                        return $record->questions()->count();
                    })
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'primary' : 'gray'),

                Tables\Columns\TextColumn::make('total_points')
                    ->label('Сумма баллов')
                    ->getStateUsing(function ($record) {
                        return $record->questions()->sum('points');
                    })
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('warning')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('student_progress_count')
                    ->label('Пройдено')
                    ->getStateUsing(function ($record) {
                        return $record->studentProgress()->count();
                    })
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('task')
                    ->relationship('task', 'title')
                    ->label('Задание урока')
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('questions')
                    ->label('Вопросы')
                    ->icon('heroicon-o-question-mark-circle')
                    ->url(fn ($record) => QuestionResource::getUrl('index', [
                        'tableFilters[questionable_type][value]' => 'homework',
                        'tableFilters[questionable_id][value]' => $record->id
                    ]))
                    ->color('success')
                    ->iconButton(),

                Tables\Actions\Action::make('progress')
                    ->label('Прогресс')
                    ->icon('heroicon-o-chart-bar')
                    ->url(fn ($record) => StudentProgressResource::getUrl('index', [
                        'tableFilters[progressable_type][value]' => 'homework',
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
            ->emptyStateHeading('Нет домашних заданий')
            ->emptyStateDescription('Создайте первое домашнее задание')
            ->emptyStateIcon('heroicon-o-book-open')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Создать домашнее задание')
                    ->icon('heroicon-o-plus'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomework::route('/'),
            'create' => Pages\CreateHomework::route('/create'),
            'view' => Pages\ViewHomework::route('/{record}'),
            'edit' => Pages\EditHomework::route('/{record}/edit'),
        ];
    }

    public static function afterCreate($record): void
    {
        static::updateMaxScore($record);
    }

    public static function afterSave($record): void
    {
        static::updateMaxScore($record);
    }

    protected static function updateMaxScore(Homework $record): void
    {
        $totalPoints = $record->questions()->sum('points');
        if ($record->max_score != $totalPoints) {
            $record->update(['max_score' => $totalPoints]);
        }
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
