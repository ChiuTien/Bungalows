<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    public static function coefficient(string $date): int
    {
        $jourAnnee = substr($date, 5);

        if (
            ($jourAnnee >= '07-15' && $jourAnnee <= '09-15')
            || $jourAnnee >= '12-15'
            || $jourAnnee <= '01-05'
        ) {
            return 150;
        }

        if (
            ($jourAnnee >= '05-01' && $jourAnnee <= '07-14')
            || ($jourAnnee >= '09-16' && $jourAnnee <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    public static function estHaute(string $date): bool
    {
        return self::coefficient($date) === 150;
    }

    public static function estPeriodeNoel(string $date): bool
    {
        $jourAnnee = substr($date, 5);
        return $jourAnnee >= '12-24' || $jourAnnee <= '01-01';
    }
}
