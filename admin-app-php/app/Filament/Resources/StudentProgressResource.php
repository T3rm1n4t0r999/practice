<?php
// app/Filament/Resources/StudentProgressResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\StudentProgressResource\Pages;
use App\Models\StudentProgress;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentProgressResource extends Resource
{
    protected static ?string $model = StudentProgress::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Аналитика';

    protected static ?string $label = 'Прогресс студента';

    protected static ?string $pluralLabel = 'Прогресс студентов';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Информация о задании')
                    ->schema([
                        Forms\Components\Select::make('progressable_type')
                            ->label('Тип задания')
                            ->options([
                                'lesson_task' => 'Задание урока',
                                'homework' => 'Домашняя работа',
                                'training' => 'Тренажер',
                            ])
                            ->required()
                            ->reactive(),

                        Forms\Components\TextInput::make('progressable_id')
                            ->label('ID задания')
                            ->numeric()
                            ->required()
                            ->minValue(1),

                        Forms\Components\Select::make('student_id')
                            ->label('Студент')
                            ->relationship('student', 'firstname')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('Результаты выполнения')
                    ->schema([
                        Forms\Components\TextInput::make('points')
                            ->label('Набранные баллы')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('Ответы студента')
                    ->schema([
                        Forms\Components\KeyValue::make('answers')
                            ->label('Ответы')
                            ->keyLabel('ID вопроса')
                            ->valueLabel('Ответ студента')
                            ->addable(false)
                            ->deletable(false),

                        Forms\Components\KeyValue::make('attached_files')
                            ->label('Прикрепленные файлы')
                            ->addable(false)
                            ->deletable(false)
                            ->visible(fn ($record) => !empty($record?->attached_files)),
                    ]),

                Forms\Components\Section::make('Дополнительно')
                    ->schema([
                        Forms\Components\KeyValue::make('metadata')
                            ->label('Метаданные')
                            ->addable(false)
                            ->deletable(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.firstname')
                    ->label('Студент')
                    ->searchable()
                    ->sortable(),


                Tables\Columns\BadgeColumn::make('progressable_type')
                    ->label('Тип задания')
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

                Tables\Columns\TextColumn::make('progressable_id')
                    ->label('ID задания')
                    ->sortable(),

                Tables\Columns\TextColumn::make('points')
                    ->label('Баллы')
                    ->sortable()
                    ->color(fn ($record) => $record->points > 0 ? 'success' : 'danger'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('progressable_type')
                    ->label('Тип задания')
                    ->options([
                        'lesson_task' => 'Задание урока',
                        'homework' => 'Домашняя работа',
                        'training' => 'Тренажер',
                    ]),

                Tables\Filters\SelectFilter::make('student')
                    ->label('Студент')
                    ->relationship('student', 'firstname')
                    ->searchable()
                    ->preload(),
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
            'index' => Pages\ListStudentProgress::route('/'),
            'create' => Pages\CreateStudentProgress::route('/create'),
            'view' => Pages\ViewStudentProgress::route('/{record}'),
            'edit' => Pages\EditStudentProgress::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
