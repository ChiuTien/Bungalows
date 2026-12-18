<?php
declare(strict_types=1);

namespace Bungalows;

final class Validite {
    public static function erreursR4(int $adultes, int $nuits): array
    {
        $erreurs = [];

        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }

        if ($nuits > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        return $erreurs;
    }
}
