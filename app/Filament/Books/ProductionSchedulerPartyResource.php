<?php

namespace App\Filament\Books;

use App\Filament\Books\ProductionSchedulerPartyResource\Pages;
use App\Models\ProductionSchedulerParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductionSchedulerPartyResource extends Resource
{
    protected static ?string $model = ProductionSchedulerParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Production Scheduler';

    protected static ?string $modelLabel = 'Accounts · Production Scheduler';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\Toggle::make('credit_ok')->label('Credit ok'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('credit_ok')->label('Credit ok')->boolean(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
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
