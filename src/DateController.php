<?php
declare(strict_types=1);

namespace Bungalows;

use DateTime;

class DateController
{
    public function VerificationDate($reservation, $dateDuJour)
    {
        $arrivee = $reservation['arrivee'];
        $depart = $reservation['depart'];

        // Vérifier que les deux dates sont de vraies dates
        $dateArrivee = DateTime::createFromFormat('!Y-m-d', $arrivee);
        $erreurArrivee = DateTime::getLastErrors();

        if (
            !$dateArrivee ||
            ($erreurArrivee !== false &&
            ($erreurArrivee['warning_count'] > 0 || $erreurArrivee['error_count'] > 0)) ||
            $dateArrivee->format('Y-m-d') !== $arrivee
        ) {
            return "La date d'arrivée est invalide.";
        }

        $dateDepart = DateTime::createFromFormat('!Y-m-d', $depart);
        $erreurDepart = DateTime::getLastErrors();

        if (
            !$dateDepart ||
            ($erreurDepart !== false &&
            ($erreurDepart['warning_count'] > 0 || $erreurDepart['error_count'] > 0)) ||
            $dateDepart->format('Y-m-d') !== $depart
        ) {
            return "La date de départ est invalide.";
        }

        // Vérifier que l'arrivée n'est pas dans le passé
        if ($arrivee < $dateDuJour) {
            return "La date d'arrivée ne peut pas être dans le passé.";
        }

        // Vérifier que le départ est après l'arrivée
        if ($depart <= $arrivee) {
            return "La date de départ doit être après la date d'arrivée.";
        }

        return null;
    }

    public function VerificationCapacite($bungalow, $reservation)
    {
        $capacite = (int) $bungalow['capacite'];
        $adultes = (int) $reservation['adultes'];
        $enfants = (int) $reservation['enfants'];

        $placesOccupees = $adultes + intdiv($enfants + 1, 2);

        if ($placesOccupees > $capacite) {
            return "La capacité du bungalow est dépassée.";
        }

        return null;
    }



   // public function 
}
?>
