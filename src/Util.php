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

    public static function calculerRemiseLongueDuree(int $nombreNuits, int $sousTotal): array
    {
        if ($nombreNuits < 0 || $sousTotal < 0) {
            throw new \InvalidArgumentException('Le nombre de nuits et le sous-total doivent être positifs.');
        }

        $pourcentage = $nombreNuits >= 14 ? 15 : ($nombreNuits >= 7 ? 10 : 0);
        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return [
            'pourcentage' => $pourcentage,
            'montant' => $montant,
        ];
    }

    /**
     * Vérifie le séjour minimal (R7).
     *
     * Règles :
     * - 5 nuits minimum si au moins une nuit tombe entre le 24 décembre et le 1er janvier (inclus)
     * - 3 nuits minimum si au moins une nuit est de haute saison (coefficient 150)
     * - 1 nuit minimum sinon
     * L'exigence la plus forte s'applique.
     *
     * @param string $arrivee Date d'arrivée AAAA-MM-JJ
     * @param string $depart Date de départ AAAA-MM-JJ
     * @param UtilDate $utilDate Instance pour connaître le coefficient de saison
     * @return string|null Message d'erreur si le séjour est trop court, null sinon
     */
    public static function verifierSejourMinimal(
        string $arrivee,
        string $depart,
        UtilDate $utilDate
    ): ?string {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new \InvalidArgumentException('Les dates du séjour doivent être valides et le départ après l’arrivée.');
        }

        $nuits = Dates::nuits($arrivee, $depart);
        $nbNuits = count($nuits);

        $nuitNoel = false;
        $nuitHauteSaison = false;

        foreach ($nuits as $nuit) {
            $moisJour = (int) (substr($nuit, 5, 2) . substr($nuit, 8, 2));

            if ($moisJour >= 1224 || $moisJour === 101) {
                $nuitNoel = true;
            }

            if ($utilDate->getCoefficientSaison($nuit) === 150) {
                $nuitHauteSaison = true;
            }
        }

        $minimum = $nuitNoel ? 5 : ($nuitHauteSaison ? 3 : 1);

        if ($nbNuits < $minimum) {
            return "Séjour trop court : {$minimum} nuits minimum requises.";
        }

        return null;
    }
}
