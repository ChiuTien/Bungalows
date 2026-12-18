<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationAIgnorer = null
    ): bool {
        $sql = "
            SELECT COUNT(*) FROM (
                SELECT 1
                FROM reservation
                WHERE id_bungalow = :id_res
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart_res
                  AND depart > :arrivee_res
                  AND (:ignore_absent IS NULL OR id <> :id_ignore)

                UNION ALL

                SELECT 1
                FROM fermeture
                WHERE id_bungalow = :id_fermeture
                  AND debut < :depart_fermeture
                  AND fin > :arrivee_fermeture
            ) AS conflits
        ";

        $requete = $db->prepare($sql);
        $requete->execute([
            'id_res' => $idBungalow,
            'depart_res' => $depart,
            'arrivee_res' => $arrivee,
            'ignore_absent' => $idReservationAIgnorer,
            'id_ignore' => $idReservationAIgnorer,
            'id_fermeture' => $idBungalow,
            'depart_fermeture' => $depart,
            'arrivee_fermeture' => $arrivee,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }
}