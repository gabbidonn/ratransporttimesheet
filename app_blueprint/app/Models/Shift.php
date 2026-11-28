<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'is_night_out' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Shift $shift) {
            if ($shift->status !== 'working') {
                $shift->start_time = null;
                $shift->finish_time = null;
                $shift->start_miles = null;
                $shift->finish_miles = null;
                $shift->total_hours = null;
                $shift->total_miles = null;
                $shift->diesel_litres = null;
                $shift->adblue_litres = null;
                $shift->loads = 0;
                $shift->overtime_hours = null;
                $shift->is_night_out = false;
                return;
            }

            if ($shift->start_time && $shift->finish_time) {
                $start = Carbon::parse($shift->start_time);
                $finish = Carbon::parse($shift->finish_time);

                if ($finish->lessThan($start)) {
                    $finish->addDay();
                }

                $diffMinutes = $start->diffInMinutes($finish) - ($shift->break_minutes ?? 0);
                $shift->total_hours = max(0, round($diffMinutes / 60, 2));
            }

            if ($shift->start_miles !== null && $shift->finish_miles !== null) {
                $shift->total_miles = max(0, $shift->finish_miles - $shift->start_miles);
            }
        });
    }
}
