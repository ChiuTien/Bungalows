<?php
declare(strict_types=1);

namespace Bungalows;

final class Util
{
    public static function getCoefficientWeekEnd(string $date): int
    {
        $dateValidee = Dates::lire($date);
        if ($dateValidee === null) {
            throw new \InvalidArgumentException('La date doit être valide et au format AAAA-MM-JJ.');
        }

        $jourSemaine = (int) $dateValidee->format('N');

        return $jourSemaine === 5 || $jourSemaine === 6 ? 120 : 100;
    }

    public static function calculerPrixNuit(
        int $prixBase,
        int $coeffSaison,
        int $coeffWeekEnd
    ): int {
        if (
            $prixBase < 0
            || !in_array($coeffSaison, [100, 120, 150], true)
            || !in_array($coeffWeekEnd, [100, 120], true)
        ) {
            throw new \InvalidArgumentException('Le prix ou les coefficients fournis sont invalides.');
        }

        return intdiv(
            $prixBase * $coeffSaison * $coeffWeekEnd + 5000,
            10000
        );
    }
}
