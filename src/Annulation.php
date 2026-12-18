<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class Annulation
{
    /**
     * Annule une réservation confirmée et retourne les montants calculés.
     *
     * @return array{erreur: string}|array{penalite: int, remboursement: int, reste_du: int}
     */
    public static function annuler(PDO $db, int $idReservation, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['erreur' => "La date d'annulation est invalide."];
        }

        $db->exec('BEGIN IMMEDIATE');

        try {
            $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
            $requete->execute(['id' => $idReservation]);
            $reservation = $requete->fetch();

            if ($reservation === false) {
                $db->exec('ROLLBACK');
                return ['erreur' => 'La réservation demandée n’existe pas.'];
            }

            if ($reservation['statut'] !== 'CONFIRMEE') {
                $db->exec('ROLLBACK');
                return ['erreur' => 'Cette réservation est déjà annulée.'];
            }

            if ($dateAnnulation >= $reservation['depart']) {
                $db->exec('ROLLBACK');
                return ['erreur' => 'Impossible d’annuler le jour du départ ou après.'];
            }

            $joursAvantArrivee = Dates::ecartJours($dateAnnulation, $reservation['arrivee']);
            $pourcentage = self::pourcentage(
                $joursAvantArrivee,
                self::arriveeEnHauteSaison($reservation['arrivee'])
            );
            $penalite = (int) round(
                (int) $reservation['net'] * $pourcentage / 100,
                0,
                PHP_ROUND_HALF_UP
            );
            $remboursement = max(0, (int) $reservation['verse'] - $penalite);
            $resteDu = max(0, $penalite - (int) $reservation['verse']);

            $miseAJour = $db->prepare(
                "UPDATE reservation
                 SET statut = 'ANNULEE',
                     penalite = :penalite,
                     remboursement = :remboursement,
                     annulee_le = :annulee_le
                 WHERE id = :id AND statut = 'CONFIRMEE'"
            );
            $miseAJour->execute([
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'annulee_le' => $dateAnnulation,
                'id' => $idReservation,
            ]);

            if ($miseAJour->rowCount() !== 1) {
                $db->exec('ROLLBACK');
                return ['erreur' => 'Cette réservation a déjà été annulée.'];
            }

            $db->exec('COMMIT');

            return [
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'reste_du' => $resteDu,
            ];
        } catch (Throwable $erreur) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $erreur;
        }
    }

    private static function pourcentage(int $joursAvantArrivee, bool $hauteSaison): int
    {
        $seuils = $hauteSaison ? [28, 14, 4] : [14, 7, 2];

        if ($joursAvantArrivee >= $seuils[0]) {
            return 0;
        }
        if ($joursAvantArrivee >= $seuils[1]) {
            return 30;
        }
        if ($joursAvantArrivee >= $seuils[2]) {
            return 70;
        }
        return 100;
    }

    private static function arriveeEnHauteSaison(string $arrivee): bool
    {
        $jourAnnee = substr($arrivee, 5);

        return ($jourAnnee >= '07-15' && $jourAnnee <= '09-15')
            || $jourAnnee >= '12-15'
            || $jourAnnee <= '01-05';
    }
}
