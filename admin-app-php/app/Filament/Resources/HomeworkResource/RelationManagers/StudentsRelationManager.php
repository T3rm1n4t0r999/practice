<?php

namespace App\Filament\Resources\HomeworkResource\RelationManagers;

use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    protected static ?string $title = 'Студенты с доступом';

    protected static ?string $modelLabel = 'Студент';

    protected static ?string $pluralModelLabel = 'Студенты';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('telegram_id')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('firstname')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('telegram_id')
                    ->label('Telegram ID')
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

                Tables\Columns\TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Роль')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'guest' => 'gray',
                        'student' => 'success',
                        'premium' => 'warning',
                    }),

                Tables\Columns\TextColumn::make('score')
                    ->label('Баллы')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('rank')
                    ->label('Ранг')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Добавлен')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'guest' => 'Гость',
                        'student' => 'Студент',
                        'premium' => 'Премиум',
                    ])
                    ->label('Роль'),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->label('Добавить студента')
                    ->recordSelectOptionsQuery(fn (Builder $query) => $query->whereNotIn('id',
                        $this->getOwnerRecord()->students()->pluck('students.id')
                    ))
                    ->recordSelectSearchColumns(['telegram_id', 'firstname', 'lastname', 'username']),
            ])
            ->actions([
                Tables\Actions\DetachAction::make()
                    ->label('Убрать доступ'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DetachBulkAction::make()
                        ->label('Убрать доступ у выбранных'),
                ]),
            ]);
    }
}
