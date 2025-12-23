<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Студенты';

    protected static ?string $modelLabel = 'Студент';

    protected static ?string $pluralModelLabel = 'Студенты';

    protected static ?string $navigationGroup = 'Пользователи';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\TextInput::make('telegram_id')
                            ->label('Telegram ID')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('username')
                            ->label('Username')
                            ->prefix('@')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('firstname')
                            ->label('Имя')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('lastname')
                            ->label('Фамилия')
                            ->default('')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Статус и прогресс')
                    ->schema([
                        Forms\Components\Select::make('role')
                            ->label('Роль')
                            ->options([
                                'guest' => 'Гость',
                                'student' => 'Студент',
                                'premium' => 'Премиум',
                            ])
                            ->default('guest')
                            ->required(),

                        Forms\Components\TextInput::make('score')
                            ->label('Баллы')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Forms\Components\TextInput::make('rank')
                            ->label('Ранг')
                            ->default('Новичок')
                            ->maxLength(255),
                    ])->columns(3),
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

                Tables\Columns\TextColumn::make('telegram_id')
                    ->label('Telegram ID')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('username')
                    ->label('Username')
                    ->formatStateUsing(fn ($state) => $state ? '@' . $state : '-')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('firstname')
                    ->label('Имя')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('lastname')
                    ->label('Фамилия')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('role')
                    ->label('Роль')
                    ->colors([
                        'gray' => 'guest',
                        'success' => 'student',
                        'warning' => 'premium',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'guest' => 'Гость',
                        'student' => 'Студент',
                        'premium' => 'Премиум',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('score')
                    ->label('Баллы')
                    ->sortable()
                    ->alignRight(),

                Tables\Columns\TextColumn::make('rank')
                    ->label('Ранг')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Зарегистрирован')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Роль')
                    ->options([
                        'guest' => 'Гость',
                        'student' => 'Студент',
                        'premium' => 'Премиум',
                    ]),

                Tables\Filters\Filter::make('has_high_score')
                    ->label('Высокие баллы')
                    ->query(fn (Builder $query) => $query->where('score', '>', 100)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
            'view' => Pages\ViewStudent::route('/{record}')
        ];
    }
}
