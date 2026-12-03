<?php

namespace App\Filament\Books;

use App\Filament\Books\TrainingTrackerEducationRecordResource\Pages;
use App\Models\TrainingTrackerEducationRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TrainingTrackerEducationRecordResource extends Resource
{
    protected static ?string $model = TrainingTrackerEducationRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Training Tracker Education';

    protected static ?string $modelLabel = 'Training Tracker Education';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('student_code')->label('Learner code')->required()->maxLength(180),
                Forms\Components\TextInput::make('course_name')->label('Course')->required()->maxLength(180),
                Forms\Components\DatePicker::make('session_on')->label('Session date'),
                Forms\Components\Toggle::make('present_flag')->label('Present'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student_code')->label('Learner code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('session_on')->label('Session date')->date()->sortable(),
                Tables\Columns\IconColumn::make('present_flag')->label('Present')->boolean(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
