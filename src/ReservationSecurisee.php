<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class ReservationSecurisee
{
    /**
     * Revalide et enregistre la demande avec son devis sous verrou d'écriture SQLite.
     *
     * @param array{id_bungalow: int, nom_client: string, email: string, arrivee: string, depart: string, adultes: int, enfants: int} $demande
     * @return array{erreurs: list<string>}|array{id: int, devis: array<string, mixed>}
     */
    public static function enregistrer(PDO $db, array $demande, string $jour): array
    {
        $db->exec('PRAGMA busy_timeout = 5000');
        $transactionOuverte = false;

        try {
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $resultat = self::enregistrerSousVerrou($db, $demande, $jour);
            if (isset($resultat['erreurs'])) {
                $db->exec('ROLLBACK');
                $transactionOuverte = false;
                return $resultat;
            }

            $db->exec('COMMIT');
            $transactionOuverte = false;

            return $resultat;
        } catch (Throwable $erreur) {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
            throw $erreur;
        }
    }

    /**
     * Contrôle et insère une réservation. L'appelant doit posséder le verrou immédiat.
     *
     * @param array{id_bungalow: int, nom_client: string, email: string, arrivee: string, depart: string, adultes: int, enfants: int} $demande
     * @return array{erreurs: list<string>}|array{id: int, devis: array<string, mixed>}
     */
    public static function enregistrerSousVerrou(PDO $db, array $demande, string $jour): array
    {
        $devis = CalculateurDevis::calculer($db, $demande, $jour);
        if ($devis['erreurs'] !== []) {
            return ['erreurs' => $devis['erreurs']];
        }

        $insertion = $db->prepare(
            "INSERT INTO reservation (
                id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                net, taxe, verse, cree_le
            ) VALUES (
                :id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                :net, :taxe, :verse, :cree_le
            )"
        );
        $insertion->execute([
            'id_bungalow' => $demande['id_bungalow'],
            'nom_client' => $demande['nom_client'],
            'email' => $demande['email'],
            'arrivee' => $demande['arrivee'],
            'depart' => $demande['depart'],
            'adultes' => $demande['adultes'],
            'enfants' => $demande['enfants'],
            'net' => $devis['net'],
            'taxe' => $devis['taxe'],
            'verse' => $devis['acompte'],
            'cree_le' => $jour,
        ]);

        return ['id' => (int) $db->lastInsertId(), 'devis' => $devis];
    }
}
