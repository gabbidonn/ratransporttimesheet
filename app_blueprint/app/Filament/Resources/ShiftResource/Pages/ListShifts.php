<?php

namespace App\Filament\Resources\ShiftResource\Pages;

use App\Filament\Resources\ShiftResource;
use App\Models\Shift;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListShifts extends ListRecords
{
    protected static string $resource = ShiftResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Log Daily Shift'),

            Actions\Action::make('exportPdf')
                ->label('Export Monthly Sheet (PDF)')
                ->icon('heroicon-o-document-arrow-down')
                ->visible(fn () => Auth::user()?->isManager())
                ->form([
                    Forms\Components\Select::make('user_id')
                        ->label('Driver')
                        ->options(User::pluck('name', 'id'))
                        ->required(),
                    Forms\Components\Select::make('month')
                        ->options(collect(range(0, 11))->mapWithKeys(function ($i) {
                            $date = now()->subMonths($i);
                            return [$date->format('Y-m') => $date->format('F Y')];
                        }))
                        ->default(now()->format('Y-m'))
                        ->required(),
                ])
                ->action(function (array $data) {
                    $driver = User::findOrFail($data['user_id']);
                    $start = Carbon::parse($data['month'] . '-01');
                    $end = $start->copy()->endOfMonth();

                    $shifts = Shift::where('user_id', $driver->id)
                        ->whereBetween('date', [$start, $end])
                        ->get()
                        ->keyBy(fn ($item) => $item->date->format('Y-m-d'));

                    $pdf = Pdf::loadView('pdf.timesheet', [
                        'driver' => $driver,
                        'monthLabel' => $start->format('F Y'),
                        'days' => CarbonPeriod::create($start, $end),
                        'shifts' => $shifts,
                    ])->setPaper('a4', 'landscape');

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        "Timesheet_{$driver->name}_{$start->format('Y_m')}.pdf"
                    );
                }),
        ];
    }
}
