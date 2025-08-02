<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required(),
                Select::make('tagsType1')
                    ->label('Type 1 Tags')
                    ->relationship('tagsType1', 'name')
                    ->searchable(['name'])
                    ->preload()
                    ->multiple()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required(),
                    ]),
                Select::make('tagsType2')
                    ->label('Type 2 Tags')
                    ->relationship('tagsType2', 'name')
                    ->searchable(['name'])
                    ->preload()
                    ->multiple()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required(),
                    ]),
                Select::make('tagsOther')
                    ->label('Type Other')
                    ->relationship('tagsOther', 'name')
                    ->searchable(['name'])
                    ->preload()
                    ->multiple()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('tags.name')->label('Tags Type 1'),
                TextColumn::make('tagsType1.name')->label('Tags Type 1'),
                TextColumn::make('tagsType2.name')->label('Tags Type 2'),
                TextColumn::make('tagsOther.name')->label('Tags Type 2'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
