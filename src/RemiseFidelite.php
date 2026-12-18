<?php
declare(strict_types=1);

namespace Bungalows;
class RemiseFidelite{
    public function remise($email_client, $dateDuJour, $hauteSaison)
    {
        if ($hauteSaison) {
            return 0;
        }

        $db = Base::ouvrir();

        $sql = "SELECT COUNT(*)
                FROM reservation
                WHERE UPPER(TRIM(email)) = UPPER(TRIM(:email))
                AND statut = 'CONFIRMEE'
                AND depart <= :dateDuJour";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            ':email' => $email_client,
            ':dateDuJour' => $dateDuJour
        ]);

        $nbr_sejour = (int) $stmt->fetchColumn();

        if ($nbr_sejour >= 5) {
            return 8;
        }

        if ($nbr_sejour >= 2) {
            return 5;
        }

        return 0;
    }
} 
?>