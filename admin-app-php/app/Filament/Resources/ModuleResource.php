<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ModuleResource\Pages;
use App\Filament\Resources\ModuleResource\RelationManagers;
use App\Models\Module;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ModuleResource extends Resource
{
    protected static ?string $model = Module::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Модули';

    protected static ?string $modelLabel = 'Модуль';

    protected static ?string $pluralModelLabel = 'Модули';

    protected static ?string $navigationGroup = 'Обучение';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\Select::make('course_id')
                            ->label('Курс')
                            ->relationship('course', 'title')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('title')
                            ->label('Название модуля')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Описание модуля')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Дополнительная информация')
                    ->schema([
                        Forms\Components\Placeholder::make('lessons_count')
                            ->label('Количество уроков')
                            ->content(fn ($record) => $record ? $record->lessons->count() : '0'),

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

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Курс')
                    ->sortable()
                    ->searchable()
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    }),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название модуля')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('description')
                    ->label('Описание')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('lessons_count')
                    ->label('Уроки')
                    ->counts('lessons')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => match(true) {
                        $state === 0 => 'gray',
                        $state <= 5 => 'success',
                        $state <= 10 => 'warning',
                        default => 'primary',
                    }),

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
                Tables\Filters\SelectFilter::make('course_id')
                    ->label('Курс')
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\Filter::make('has_lessons')
                    ->label('С уроками')
                    ->query(fn (Builder $query) => $query->has('lessons')),

                Tables\Filters\Filter::make('no_lessons')
                    ->label('Без уроков')
                    ->query(fn (Builder $query) => $query->doesntHave('lessons')),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->iconButton(),

                Tables\Actions\DeleteAction::make()
                    ->iconButton(),

                Tables\Actions\Action::make('lessons')
                    ->label('Уроки')
                    ->icon('heroicon-o-book-open')
                    ->url(fn ($record) => LessonResource::getUrl('index', ['module_id' => $record->id]))
                    ->iconButton()
                    ->color('success'),

                Tables\Actions\ViewAction::make()
                    ->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Нет модулей')
            ->emptyStateDescription('Создайте первый модуль для организации уроков')
            ->emptyStateIcon('heroicon-o-squares-2x2')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Создать модуль')
                    ->icon('heroicon-o-plus'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                if (request()->has('course_id')) {
                    $query->where('course_id', request('course_id'));
                }
            });
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\LessonsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListModules::route('/'),
            'create' => Pages\CreateModule::route('/create'),
            'edit' => Pages\EditModule::route('/{record}/edit'),
            'view' => Pages\ViewModule::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
}
