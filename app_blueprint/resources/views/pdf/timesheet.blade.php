<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 0; }
        .header { width: 100%; margin-bottom: 10px; border-bottom: 2px solid #000; padding-bottom: 5px; }
        .header td { font-weight: bold; font-size: 13px; }
        table.grid { width: 100%; border-collapse: collapse; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 3px 4px; text-align: center; }
        table.grid th { background-color: #f0f0f0; font-size: 9px; }
        .totals td { font-weight: bold; background-color: #e8e8e8; }
        .holiday-row { color: #555; font-style: italic; text-transform: uppercase; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>R &amp; A TRANSPORT &mdash; TIME SHEET</td>
            <td>NAME :- {{ $driver->name }}</td>
            <td style="text-align: right;">MONTH : {{ $monthLabel }}</td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th>DATE</th>
                <th>REG</th>
                <th>PLANT</th>
                <th>START TIME</th>
                <th>BREAK</th>
                <th>FINISH TIME</th>
                <th>HOURS</th>
                <th>START MILES</th>
                <th>FINISH MILES</th>
                <th>DIESEL</th>
                <th>ADBLUE</th>
                <th>LOADS</th>
                <th>OT</th>
                <th>N/O</th>
            </tr>
        </thead>
        <tbody>
            @foreach($days as $day)
                @php $shift = $shifts->get($day->format('Y-m-d')); @endphp
                <tr>
                    <td><strong>{{ $day->format('jS') }}</strong></td>
                    @if(!$shift)
                        <td colspan="13"></td>
                    @elseif($shift->status !== 'working')
                        <td colspan="13" class="holiday-row">{{ $shift->status }}</td>
                    @else
                        <td>{{ $shift->vehicle_reg }}</td>
                        <td>{{ $shift->plant }}</td>
                        <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}</td>
                        <td>{{ $shift->break_minutes }}</td>
                        <td>{{ \Carbon\Carbon::parse($shift->finish_time)->format('H:i') }}</td>
                        <td>{{ number_format($shift->total_hours, 2) }}</td>
                        <td>{{ $shift->start_miles }}</td>
                        <td>{{ $shift->finish_miles }}</td>
                        <td>{{ $shift->diesel_litres }}</td>
                        <td>{{ $shift->adblue_litres }}</td>
                        <td>{{ $shift->loads }}</td>
                        <td>{{ $shift->overtime_hours }}</td>
                        <td>{{ $shift->is_night_out ? 'YES' : '' }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="totals">
                <td colspan="6" style="text-align: right;">TOTAL</td>
                <td>{{ number_format($shifts->sum('total_hours'), 2) }}</td>
                <td colspan="2">{{ $shifts->sum('total_miles') }} mi</td>
                <td>{{ $shifts->sum('diesel_litres') }}</td>
                <td>{{ $shifts->sum('adblue_litres') }}</td>
                <td>{{ $shifts->sum('loads') }}</td>
                <td>{{ $shifts->sum('overtime_hours') }}</td>
                <td>{{ $shifts->where('is_night_out', true)->count() }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
