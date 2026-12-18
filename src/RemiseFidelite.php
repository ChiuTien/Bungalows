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

        $sqlRemise = "SELECT r.pourcentage
                    FROM remise r
                    JOIN type_remise t ON t.id = r.type_remise_id
                    WHERE t.nom = 'FIDELITE'
                    AND r.seuil <= :nbr_sejour
                    ORDER BY r.seuil DESC
                    LIMIT 1";

        $stmtRemise = $db->prepare($sqlRemise);
        $stmtRemise->execute([
            ':nbr_sejour' => $nbr_sejour
        ]);

        return (int) ($stmtRemise->fetchColumn() ?: 0);
    }

    public function choisirRemise($remiseDuree, $remiseFidelite)
    {
        return max($remiseDuree, $remiseFidelite);
    }


    public function calculerMontantRemise($prix_total, $remise)
    {
        return $prix_total * ($remise / 100);
    }

    public function calculerTaxe($adultes, $nombreNuits)
    {
        $db = Base::ouvrir();

        $sql = "SELECT limite_nuit, prix_taxe
                FROM taxe_sejour
                LIMIT 1";
        $taxe = $db->query($sql)->fetch(\PDO::FETCH_ASSOC);

        if (!$taxe) {
            throw new \RuntimeException("Configuration de la taxe introuvable.");
        }

        $nuitsTaxables = min($nombreNuits, $taxe['limite_nuit']);

        return $adultes * $nuitsTaxables * $taxe['prix_taxe'];
    }

    public function calculerAcompte($net, $dateArrivee, $dateDuJour)
    {
        $arrivee = new \DateTimeImmutable($dateArrivee);
        $aujourdHui = new \DateTimeImmutable($dateDuJour);

        $joursRestants = (int) $aujourdHui->diff($arrivee)->format('%r%a');

        if ($joursRestants < 7) {
            return $net;
        }

        $acompte = $net * 0.30;

        $acompte = ceil($acompte / 1000) * 1000;

        return min($acompte, $net);
    }

    public function calculNet($sousTotal, $montantRemise)
    {
        return $sousTotal - $montantRemise;
    }

    public function calculerPrixTotal($net, $taxe)
    {
        return $net + $taxe;
    }
}  
?>