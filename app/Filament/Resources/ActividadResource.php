<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActividadResource\Pages;
use App\Models\Actividad;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ActividadResource extends Resource
{
    protected static ?string $model = Actividad::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
       return $form
        ->schema([
            DatePicker::make('fecha')
                ->required()
                ->default(now()),
            Select::make('tipo_actividad')
                ->options([
                    'Soporte GLPI' => 'Soporte GLPI',
                    'Desarrollo de Sistemas' => 'Desarrollo de Sistemas',
                    'Mantenimiento a Sistemas' => 'Mantenimiento a Sistemas',
                    'Mejoras Tecnológicas' => 'Mejoras Tecnológicas',
                ])
                ->required(),
            TextInput::make('solicitud')
                ->label('Actividad/Solicitud')
                ->required(),
            TextInput::make('area')
                ->label('Área Solicitante')
                ->required(),
            Textarea::make('descripcion')
                ->label('Descripción de la actividad')
                ->rows(4)
                ->columnSpanFull(),
        ]);
}
    

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                \Filament\Tables\Columns\TextColumn::make('fecha')->date()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('tipo_actividad')->badge(),
                \Filament\Tables\Columns\TextColumn::make('solicitud')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('area')->searchable()
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                \Filament\Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListActividads::route('/'),
            'create' => Pages\CreateActividad::route('/create'),
            'edit' => Pages\EditActividad::route('/{record}/edit'),
        ];
    }
}
