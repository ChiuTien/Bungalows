<?php
declare(strict_types=1);

namespace Bungalows;
use PDO;

final class RemiseFidelite
{
    public function __construct(private PDO $db)
    {
    }

    public function remiseFidelite(string $emailClient, string $dateDuJour, bool $hauteSaison): int
    {
        if ($hauteSaison || trim($emailClient) === '') {
            return 0;
        }

        if (Dates::lire($dateDuJour) === null) {
            throw new \InvalidArgumentException('La date du jour doit être valide et au format AAAA-MM-JJ.');
        }

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE UPPER(TRIM(email)) = UPPER(TRIM(:email))
              AND statut = 'CONFIRMEE'
              AND depart <= :date_du_jour
        ";

        $requete = $this->db->prepare($sql);
        $requete->execute([
            'email' => $emailClient,
            'date_du_jour' => $dateDuJour,
        ]);

        $nombreSejoursTermines = (int) $requete->fetchColumn();

        $requeteRemise = $this->db->prepare("
            SELECT r.pourcentage
            FROM remise r
            JOIN type_remise t ON t.id = r.type_remise_id
            WHERE t.nom = 'FIDELITE'
              AND r.seuil <= :nombre_sejours
            ORDER BY r.seuil DESC
            LIMIT 1
        ");
        $requeteRemise->execute(['nombre_sejours' => $nombreSejoursTermines]);

        return (int) ($requeteRemise->fetchColumn() ?: 0);
    }

    public function choisirRemise(int $remiseDuree, int $remiseFidelite): array
    {
        if (
            !in_array($remiseDuree, [0, 5, 8, 10, 15], true)
            || !in_array($remiseFidelite, [0, 5, 8], true)
        ) {
            throw new \InvalidArgumentException('Pourcentage de remise invalide.');
        }

        if ($remiseDuree >= $remiseFidelite) {
            return [
                'type' => $remiseDuree === 0 ? 'aucune' : 'longue_duree',
                'pourcentage' => $remiseDuree,
            ];
        }

        return ['type' => 'fidelite', 'pourcentage' => $remiseFidelite];
    }

    public function calculerMontantRemise(int $sousTotal, int $pourcentage): int
    {
        if ($sousTotal < 0 || !in_array($pourcentage, [0, 5, 8, 10, 15], true)) {
            throw new \InvalidArgumentException('Sous-total ou pourcentage de remise invalide.');
        }

        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    public function calculerTaxe(int $adultes, int $nombreNuits): int
    {
        if ($adultes < 0 || $nombreNuits < 0) {
            throw new \InvalidArgumentException('Le nombre d’adultes et de nuits ne peut pas être négatif.');
        }

        $taxe = $this->db->query("
            SELECT limite_nuit, prix_taxe
            FROM taxe_sejour
            ORDER BY id
            LIMIT 1
        ")->fetch(PDO::FETCH_ASSOC);

        if (!$taxe) {
            throw new \RuntimeException('Configuration de la taxe introuvable.');
        }

        $nuitsTaxables = min($nombreNuits, (int) $taxe['limite_nuit']);

        return $adultes * $nuitsTaxables * (int) $taxe['prix_taxe'];
    }

    public function calculerAcompte(int $net, string $dateArrivee, string $dateDuJour): int
    {
        if ($net < 0 || Dates::lire($dateArrivee) === null || Dates::lire($dateDuJour) === null) {
            throw new \InvalidArgumentException('Net ou date invalide pour le calcul de l’acompte.');
        }

        $joursRestants = Dates::ecartJours($dateDuJour, $dateArrivee);

        if ($joursRestants < 7) {
            return $net;
        }

        $acompteArrondi = intdiv($net * 3 + 9999, 10000) * 1000;
        return min($acompteArrondi, $net);
    }

    public function calculNet(int $sousTotal, int $montantRemise): int
    {
        if ($sousTotal < 0 || $montantRemise < 0 || $montantRemise > $sousTotal) {
            throw new \InvalidArgumentException('Montants de sous-total ou de remise invalides.');
        }

        return $sousTotal - $montantRemise;
    }

    public function calculerPrixTotal(int $net, int $taxe): int
    {
        if ($net < 0 || $taxe < 0) {
            throw new \InvalidArgumentException('Le net et la taxe ne peuvent pas être négatifs.');
        }

        return $net + $taxe;
    }
}