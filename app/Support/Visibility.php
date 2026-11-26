<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class Visibility
{
    /** True when today (app timezone) falls within the optional from/until dates, inclusive. */
    public static function isVisible(CarbonInterface|string|null $from, CarbonInterface|string|null $until): bool
    {
        $today = today();

        if ($from && Carbon::parse($from)->startOfDay()->gt($today)) {
            return false;
        }

        if ($until && Carbon::parse($until)->endOfDay()->lt($today)) {
            return false;
        }

        return true;
    }
}
