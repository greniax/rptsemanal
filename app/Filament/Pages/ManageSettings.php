<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ManageSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.manage-settings';
    protected static ?string $navigationLabel = 'Ajustes del Sistema';

    public ?array $data = [];

    public function mount(): void
    {
        // Cargamos los datos actuales o creamos uno vacío
        $settings = Setting::first() ?? new Setting();
        $this->form->fill($settings->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('app_name')
                    ->label('Nombre de la App')
                    ->default('Filament App')
                    ->required(),
                Select::make('font_family')
                    ->label('Fuente')
                    ->options([
                        'Inter' => 'Inter',
                        'Poppins' => 'Poppins',
                        'Roboto' => 'Roboto',
                        'Montserrat' => 'Montserrat',
                    ])
                    ->default('Inter'),
                FileUpload::make('logo_path')
                    ->label('Logo de la Aplicación')
                    ->image()
                    ->directory('settings'),
                
                ColorPicker::make('primary_color')
                    ->label('Color Primario')
                    ->default('#f59e0b')
                    ->helperText('Default (Amber): #f59e0b'),
                ColorPicker::make('secondary_color')
                    ->label('Color Secundario')
                    ->default('#6b7280')
                    ->helperText('Default (Gray): #6b7280'),
                ColorPicker::make('success_color')
                    ->label('Color Éxito')
                    ->default('#10b981')
                    ->helperText('Default (Emerald): #10b981'),
                ColorPicker::make('warning_color')
                    ->label('Color Advertencia')
                    ->default('#f97316')
                    ->helperText('Default (Orange): #f97316'),
                ColorPicker::make('danger_color')
                    ->label('Color Peligro')
                    ->default('#f43f5e')
                    ->helperText('Default (Rose): #f43f5e'),
                ColorPicker::make('info_color')
                    ->label('Color Información')
                    ->default('#0ea5e9')
                    ->helperText('Default (Sky): #0ea5e9'),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar Cambios')
                ->submit('save'),
            Action::make('reset')
                ->label('Restablecer por Defecto')
                ->color('gray')
                ->requiresConfirmation()
                ->action('resetDefaults'),
        ];
    }

    public function save(): void
    {
        $settings = Setting::first();
        
        if (!$settings) {
            $settings = new Setting();
        }

        $settings->fill($this->form->getState())->save();

        Notification::make()
            ->title('Ajustes actualizados')
            ->success()
            ->send();
            
        redirect(request()->header('Referer'));
    }

    public function resetDefaults(): void
    {
        $settings = Setting::first();
        if ($settings) {
            $settings->delete();
        }

        Notification::make()
            ->title('Ajustes restablecidos')
            ->success()
            ->send();

        redirect(request()->header('Referer'));
    }
}
