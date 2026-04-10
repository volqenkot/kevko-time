<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Deutsche bundesweite Feiertage (inkl. bewegliche Feiertage über Ostern).
 */
final class GermanHolidays
{
    public static function isHoliday(CarbonImmutable $date): bool
    {
        $y = $date->year;
        $m = $date->month;
        $d = $date->day;

        $fixed = [
            '01-01' => true,
            '05-01' => true,
            '10-03' => true,
            '12-25' => true,
            '12-26' => true,
        ];

        $key = sprintf('%02d-%02d', $m, $d);
        if (isset($fixed[$key])) {
            return true;
        }

        $easter = self::easterSunday($y);
        $moving = [
            $easter->subDays(2)->format('Y-m-d'), // Karfreitag
            $easter->addDay()->format('Y-m-d'),   // Ostermontag
            $easter->addDays(39)->format('Y-m-d'), // Christi Himmelfahrt
            $easter->addDays(50)->format('Y-m-d'), // Pfingstmontag
        ];

        return in_array($date->format('Y-m-d'), $moving, true);
    }

    /** Feiertage im Monat, die auf einen Werktag (Mo–Fr) fallen. */
    public static function weekdayHolidayCountInMonth(int $year, int $month): int
    {
        $start = CarbonImmutable::create($year, $month, 1)->startOfMonth();
        $end = $start->endOfMonth();
        $n = 0;
        for ($d = $start; $d->lte($end); $d = $d->addDay()) {
            if ($d->isWeekend()) {
                continue;
            }
            if (self::isHoliday($d)) {
                $n++;
            }
        }

        return $n;
    }

    /** Osterdatum (Gregorianisch), anonyme gregorianische Berechnung. */
    public static function easterSunday(int $year): CarbonImmutable
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return CarbonImmutable::create($year, $month, $day)->startOfDay();
    }
}
