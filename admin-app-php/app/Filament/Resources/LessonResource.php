<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\Pages;
use App\Filament\Resources\LessonResource\RelationManagers;
use App\Models\Lesson;
use App\Models\Module;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Уроки';

    protected static ?string $modelLabel = 'Урок';

    protected static ?string $pluralModelLabel = 'Уроки';

    protected static ?string $navigationGroup = 'Обучение';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\Select::make('module_id')
                            ->label('Модуль')
                            ->relationship(
                                name: 'module',
                                titleAttribute: 'title',
                                modifyQueryUsing: fn (Builder $query) => $query->with('course')
                            )
                            ->getOptionLabelFromRecordUsing(fn (Module $record) => "{$record->course->title} → {$record->title}")
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('title')
                            ->label('Название урока')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Описание урока')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Дополнительная информация')
                    ->schema([
                        Forms\Components\Placeholder::make('course_info')
                            ->label('Курс')
                            ->content(fn ($record) => $record ? $record->module->course->title : '-'),

                        Forms\Components\Placeholder::make('created_at')
                            ->label('Создан')
                            ->content(fn ($record) => $record?->created_at ? $record->created_at->format('d.m.Y H:i') : '-'),

                        Forms\Components\Placeholder::make('updated_at')
                            ->label('Обновлен')
                            ->content(fn ($record) => $record?->updated_at ? $record->updated_at->format('d.m.Y H:i') : '-'),
                    ])
                    ->columns(3)
                    ->visible(fn ($record) => $record !== null),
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

                Tables\Columns\TextColumn::make('module.course.title')
                    ->label('Курс')
                    ->sortable()
                    ->searchable()
                    ->limit(25),

                Tables\Columns\TextColumn::make('module.title')
                    ->label('Модуль')
                    ->sortable()
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название урока')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('description')
                    ->label('Описание')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('materials_count')
                    ->label('Материалы')
                    ->counts('materials')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('tasks_count')
                    ->label('Задания')
                    ->counts('tasks')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'gray'),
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
                Tables\Filters\SelectFilter::make('module_id')
                    ->label('Модуль')
                    ->relationship('module', 'title')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\SelectFilter::make('course')
                    ->label('Курс')
                    ->relationship('module.course', 'title')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\Filter::make('has_description')
                    ->label('С описанием')
                    ->query(fn (Builder $query) => $query->whereNotNull('description')),

                Tables\Filters\Filter::make('no_description')
                    ->label('Без описания')
                    ->query(fn (Builder $query) => $query->whereNull('description')),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->iconButton(),

                Tables\Actions\DeleteAction::make()
                    ->iconButton(),

                Tables\Actions\ViewAction::make()
                    ->iconButton(),

                Tables\Actions\Action::make('view_content')
                    ->label('Контент')
                    ->icon('heroicon-o-document-text')
                    ->url('#') // Позже заменим на страницу контента урока
                    ->iconButton()
                    ->color('warning'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Нет уроков')
            ->emptyStateDescription('Создайте первый урок для обучения')
            ->emptyStateIcon('heroicon-o-book-open')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Создать урок')
                    ->icon('heroicon-o-plus'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                // Фильтрация по модулю, если передан параметр
                if (request()->has('module_id')) {
                    $query->where('module_id', request('module_id'));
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
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
            'view' => Pages\ViewLesson::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'success';
    }
}
