<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class ReservationSecurisee
{
    /**
     * Enregistre une demande et ses montants de devis dans une transaction SQLite immédiate.
     *
     * @param array{id_bungalow: int, nom_client: string, email: string, arrivee: string, depart: string, adultes: int, enfants: int} $demande
     * @return array{erreur: string}|array{id: int}
     */
    public static function enregistrer(
        PDO $db,
        array $demande,
        int $net,
        int $taxe,
        int $verse,
        string $jour
    ): array {
        if ($net < 0 || $taxe < 0 || $verse < 0 || $verse > $net) {
            return ['erreur' => 'Les montants du devis sont invalides.'];
        }

        $db->exec('PRAGMA busy_timeout = 5000');
        $db->exec('BEGIN IMMEDIATE');

        try {
            $dateController = new DateController();
            $erreurDate = $dateController->VerificationDate($demande, $jour);
            if ($erreurDate !== null) {
                return self::refuser($db, $erreurDate);
            }

            $bungalowRequete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
            $bungalowRequete->execute(['id' => $demande['id_bungalow']]);
            $bungalow = $bungalowRequete->fetch();

            if ($bungalow === false) {
                return self::refuser($db, 'Le bungalow demandé n’existe pas.');
            }

            $erreurCapacite = $dateController->VerificationCapacite($bungalow, $demande);
            if ($erreurCapacite !== null) {
                return self::refuser($db, $erreurCapacite);
            }

            $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
            $erreursValidite = Validite::erreursR4($demande['adultes'], $nuits);
            if ($erreursValidite !== []) {
                return self::refuser($db, implode(' ', $erreursValidite));
            }

            if (!Disponibilite::estDisponible(
                $db,
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            )) {
                return self::refuser($db, 'Le bungalow n’est pas disponible pour ces dates.');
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
                'net' => $net,
                'taxe' => $taxe,
                'verse' => $verse,
                'cree_le' => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');

            return ['id' => $id];
        } catch (Throwable $erreur) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $erreur;
        }
    }

    /** Termine la transaction avant de retourner un refus métier. */
    private static function refuser(PDO $db, string $message): array
    {
        $db->exec('ROLLBACK');
        return ['erreur' => $message];
    }
}
