<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentCourseResource\Pages;
use App\Filament\Resources\StudentCourseResource\RelationManagers;
use App\Models\StudentCourse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentCourseResource extends Resource
{
    protected static ?string $model = StudentCourse::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';

    protected static ?string $navigationLabel = 'Доступ к курсам';

    protected static ?string $modelLabel = 'Доступ к курсу';

    protected static ?string $pluralModelLabel = 'Доступ к курсам';

    protected static ?string $navigationGroup = 'Пользователи';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Назначение доступа')
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('Студент')
                            ->relationship('student', 'firstname')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->firstname} {$record->lastname} (@{$record->username})")
                            ->searchable(['firstname', 'lastname', 'username', 'telegram_id'])
                            ->preload()
                            ->required()
                            ->columnSpan(1),

                        Forms\Components\Select::make('course_id')
                            ->label('Курс')
                            ->relationship('course', 'title')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),

                        Forms\Components\Select::make('granted_by')
                            ->label('Назначен')
                            ->options([
                                'admin' => 'Администратором',
                                'auto' => 'Автоматически',
                                'system' => 'Системой',
                            ])
                            ->default('admin')
                            ->required()
                            ->columnSpan(1),

                        Forms\Components\DateTimePicker::make('granted_at')
                            ->label('Дата назначения')
                            ->default(now())
                            ->required()
                            ->columnSpan(1),
                    ])->columns(2),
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

                Tables\Columns\TextColumn::make('student.firstname')
                    ->label('Имя студента')
                    ->formatStateUsing(fn ($record) => "{$record->student->firstname} {$record->student->lastname}")
                    ->searchable(['students.firstname', 'students.lastname'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.username')
                    ->label('Username')
                    ->formatStateUsing(fn ($state) => $state ? '@' . $state : '-')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('student.telegram_id')
                    ->label('Telegram ID')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Курс')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\BadgeColumn::make('granted_by')
                    ->label('Назначен')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'admin' => 'Админ',
                        'auto' => 'Авто',
                        'system' => 'Система',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'admin',
                        'success' => 'auto',
                        'gray' => 'system',
                    ]),

                Tables\Columns\TextColumn::make('granted_at')
                    ->label('Назначен')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('student_id')
                    ->label('Студент')
                    ->relationship('student', 'firstname')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('course_id')
                    ->label('Курс')
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('granted_by')
                    ->label('Назначен')
                    ->options([
                        'admin' => 'Администратором',
                        'auto' => 'Автоматически',
                        'system' => 'Системой',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('granted_at', 'desc')
            ->emptyStateHeading('Нет назначений')
            ->emptyStateDescription('Назначьте студентам доступ к курсам')
            ->emptyStateIcon('heroicon-o-user-plus')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Назначить доступ')
                    ->icon('heroicon-o-plus'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                if (request()->has('student_id')) {
                    $query->where('student_id', request('student_id'));
                }

                if (request()->has('course_id')) {
                    $query->where('course_id', request('course_id'));
                }
            });
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentCourses::route('/'),
            'create' => Pages\CreateStudentCourse::route('/create'),
            'edit' => Pages\EditStudentCourse::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
