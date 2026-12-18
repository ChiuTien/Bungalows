<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class UtilDate
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getCoefficientSaison(string $date): int
    {
        $dateValidee = Dates::lire($date);
        if ($dateValidee === null) {
            throw new \InvalidArgumentException('La date doit être valide et au format AAAA-MM-JJ.');
        }

        $stmt = $this->db->query("
            SELECT s.coefficient, p.date_debut, p.date_fin
            FROM saison s
            JOIN periode_saison p ON p.saison_id = s.id
            ORDER BY p.id
        ");

        $cleDate = (int) $dateValidee->format('md');
        $coefficientTrouve = null;

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $debut = self::cleJourMois($row['date_debut']);
            $fin = self::cleJourMois($row['date_fin']);
            $coeff = (int) $row['coefficient'];

            if ($debut <= $fin) {
                $correspond = $cleDate >= $debut && $cleDate <= $fin;
            } else {
                $correspond = $cleDate >= $debut || $cleDate <= $fin;
            }

            if ($correspond) {
                if ($coefficientTrouve !== null) {
                    throw new \UnexpectedValueException('Les périodes de saison se chevauchent.');
                }
                $coefficientTrouve = $coeff;
            }
        }

        return $coefficientTrouve ?? 100;
    }

    private static function cleJourMois(string $jourMois): int
    {
        $date = \DateTimeImmutable::createFromFormat('!d/m/Y', $jourMois . '/2000');
        $erreurs = \DateTimeImmutable::getLastErrors();

        if (
            $date === false
            || ($erreurs !== false && ($erreurs['warning_count'] > 0 || $erreurs['error_count'] > 0))
            || $date->format('d/m/Y') !== $jourMois . '/2000'
        ) {
            throw new \UnexpectedValueException('Une période de saison contient une date JJ/MM invalide.');
        }

        return (int) $date->format('md');
    }
}
