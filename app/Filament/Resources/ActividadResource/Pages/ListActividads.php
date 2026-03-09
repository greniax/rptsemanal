<?php

namespace App\Filament\Resources\ActividadResource\Pages;

use App\Filament\Resources\ActividadResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListActividads extends ListRecords
{
    protected static string $resource = ActividadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportar')
                ->label('Exportar Reporte')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\DatePicker::make('desde')
                        ->label('Desde')
                        ->default(now()->startOfWeek(\Illuminate\Support\Carbon::MONDAY))
                        ->required(),
                    \Filament\Forms\Components\DatePicker::make('hasta')
                        ->label('Hasta')
                        ->default(now()->startOfWeek(\Illuminate\Support\Carbon::MONDAY)->addDays(4))
                        ->required(),
                ])
                ->action(function (array $data) {
                    $desde = $data['desde'];
                    $hasta = $data['hasta'];

                    $actividades = \App\Models\Actividad::query()
                        ->whereBetween('fecha', [$desde, $hasta])
                        ->orderBy('fecha', 'asc')
                        ->get();

                    $filename = "reporte_actividades_{$desde}_al_{$hasta}.csv";

                    return response()->streamDownload(
                        function () use ($actividades) {
                            $handle = fopen('php://output', 'w');
                            
                            // UTF-8 BOM for Excel compatibility
                            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

                            // Header
                            fputcsv($handle, [
                                'Fecha',
                                'Tipo de Actividad',
                                'Solicitud',
                                'Área',
                                'Descripción',
                            ]);

                            foreach ($actividades as $actividad) {
                                fputcsv($handle, [
                                    $actividad->fecha,
                                    $actividad->tipo_actividad,
                                    $actividad->solicitud,
                                    $actividad->area,
                                    $actividad->descripcion,
                                ]);
                            }

                            fclose($handle);
                        },
                        $filename,
                        [
                            'Content-Type' => 'text/csv',
                        ]
                    );
                }),
            Actions\CreateAction::make(),
        ];
    }
}
