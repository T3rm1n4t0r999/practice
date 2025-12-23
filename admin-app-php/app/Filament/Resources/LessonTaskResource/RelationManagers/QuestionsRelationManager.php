<?php
// app/Filament/Resources/LessonTaskResource/RelationManagers/QuestionsRelationManager.php
namespace App\Filament\Resources\LessonTaskResource\RelationManagers;

use App\Models\Question;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Вопросы задания';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('question')
                    ->label('Текст вопроса')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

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

                Forms\Components\TextInput::make('points')
                    ->label('Баллы')
                    ->numeric()
                    ->default(1)
                    ->minValue(0)
                    ->required(),

                Forms\Components\TextInput::make('order')
                    ->label('Порядок')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),

                Forms\Components\KeyValue::make('options')
                    ->label('Варианты ответов')
                    ->keyLabel('Ключ')
                    ->valueLabel('Текст варианта')
                    ->visible(fn ($get) => in_array($get('question_type'), ['single_choice', 'multiple_choice'])),

                Forms\Components\TagsInput::make('correct_answers')
                    ->label('Правильные ответы')
                    ->visible(fn ($get) => in_array($get('question_type'), ['single_choice', 'multiple_choice'])),

                Forms\Components\Textarea::make('correct_answers')
                    ->label('Правильный ответ')
                    ->rows(3)
                    ->visible(fn ($get) => in_array($get('question_type'), ['text'])),

                Forms\Components\Textarea::make('correct_answers')
                    ->label('Пример кода')
                    ->rows(5)
                    ->visible(fn ($get) => in_array($get('question_type'), ['code'])),

                Forms\Components\Textarea::make('explanation')
                    ->label('Объяснение')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question')
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('Порядок')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('question')
                    ->label('Вопрос')
                    ->limit(50)
                    ->searchable(),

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

                Tables\Columns\TextColumn::make('points')
                    ->label('Баллы')
                    ->sortable()
                    ->alignCenter()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->after(function ($record) {
                        // Обновляем max_score задания после добавления вопроса
                        $lessonTask = $this->getOwnerRecord();
                        $totalPoints = $lessonTask->questions()->sum('points');
                        $lessonTask->update(['max_score' => $totalPoints]);
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function ($record) {
                        // Обновляем max_score задания после редактирования вопроса
                        $lessonTask = $this->getOwnerRecord();
                        $totalPoints = $lessonTask->questions()->sum('points');
                        $lessonTask->update(['max_score' => $totalPoints]);
                    }),
                Tables\Actions\DeleteAction::make()
                    ->after(function ($record) {
                        // Обновляем max_score задания после удаления вопроса
                        $lessonTask = $this->getOwnerRecord();
                        $totalPoints = $lessonTask->questions()->sum('points');
                        $lessonTask->update(['max_score' => $totalPoints]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(function () {
                            // Обновляем max_score задания после массового удаления
                            $lessonTask = $this->getOwnerRecord();
                            $totalPoints = $lessonTask->questions()->sum('points');
                            $lessonTask->update(['max_score' => $totalPoints]);
                        }),
                ]),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order');
    }
}
