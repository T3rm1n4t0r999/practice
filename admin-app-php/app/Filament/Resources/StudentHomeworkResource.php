<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentHomeworkResource\Pages;
use App\Models\Student;
use App\Models\StudentHomework;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StudentHomeworkResource extends Resource
{
    protected static ?string $model = StudentHomework::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'Учебные материалы';

    protected static ?string $navigationLabel = 'Доступы к заданиям';

    protected static ?string $modelLabel = 'Доступ к заданию';

    protected static ?string $pluralModelLabel = 'Доступы к заданиям';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('homework_id')
                    ->label('Домашнее задание')
                    ->relationship('homework', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('student_id')
                    ->label('Студент')
                    ->relationship('student', 'firstname')
                    ->getOptionLabelFromRecordUsing(fn (Student $record) => "{$record->firstname} {$record->lastname} ({$record->telegram_id})")
                    ->required()
                    ->searchable()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('homework.title')
                    ->label('Домашнее задание')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.firstname')
                    ->label('Имя студента')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.lastname')
                    ->label('Фамилия студента')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.telegram_id')
                    ->label('Telegram ID')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата предоставления')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('homework')
                    ->relationship('homework', 'title')
                    ->label('Домашнее задание')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentHomework::route('/'),
            'create' => Pages\CreateStudentHomework::route('/create'),
            'edit' => Pages\EditStudentHomework::route('/{record}/edit'),
        ];
    }
}
