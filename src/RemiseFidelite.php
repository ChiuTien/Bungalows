<?php
declare(strict_types=1);

namespace Bungalows;
class RemiseFidelite{
    public function remiseFidelite($email_client, $dateDuJour, $hauteSaison)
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

        $remise = "select * from remise where :nbr_sejour >= nbr_sejour_min and :nbr_sejour <= nbr_sejour_max";
        $stmt_remise = $db->prepare($remise);
        $stmt_remise->execute([
            ':nbr_sejour' => $nbr_sejour
        ]);

        $remise = $stmt_remise->fetch();
        
        return $remise ? (float) $remise['pourcentage'] : 0;
    }

    public function choisirRemise($remiseDuree, $remiseFidelite)
    {
        if ($remiseDuree['pourcentage'] >= $remiseFidelite['pourcentage']) {
            return $remiseDuree;
        }

        return $remiseFidelite;
    }

    public function calculerTaxe($adultes, $nombreNuits)
    {
        $db = Base::ouvrir();

        $sql = "SELECT limite_nuit, prix_taxe
                FROM taxe_sejour
                LIMIT 1";

        $taxe = $db->query($sql)->fetch(PDO::FETCH_ASSOC);

        $nuitsTaxables = min($nombreNuits, $taxe['limite_nuit']);

        return $adultes * $nuitsTaxables * $taxe['prix_taxe'];
    }

}  
?>