<?php

namespace App\Support;

use Carbon\CarbonInterface;
use DateTimeInterface;

class IndonesianDate
{
    public static function format(DateTimeInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '-';
        }

        $carbon = $date instanceof CarbonInterface ? $date : new \DateTimeImmutable($date);

        return \Carbon\Carbon::instance(\DateTime::createFromInterface($carbon))
            ->locale('id')
            ->isoFormat('D MMMM YYYY');
    }
}
