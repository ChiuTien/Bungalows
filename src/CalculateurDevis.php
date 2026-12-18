<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class CalculateurDevis
{
    /**
     * Contrôle une demande et calcule tous les montants sans modifier la base.
     *
     * @param array{id_bungalow: int, nom_client: string, email: string, arrivee: string, depart: string, adultes: int, enfants: int} $demande
     * @return array{erreurs: list<string>}|array{
     *     erreurs: list<string>,
     *     lignes: list<array{0: string, 1: int|string}>,
     *     detail: list<array{0: string, 1: int}>,
     *     reservable: true,
     *     nuits: int,
     *     sous_total: int,
     *     remise: int,
     *     type_remise: string,
     *     net: int,
     *     taxe: int,
     *     total: int,
     *     acompte: int
     * }
     */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['erreurs' => ['La date du jour est invalide.']];
        }

        $dateController = new DateController();
        $erreurDate = $dateController->VerificationDate($demande, $jour);
        if ($erreurDate !== null) {
            return ['erreurs' => [$erreurDate]];
        }

        $erreurs = [];
        if ($demande['enfants'] < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        }

        $bungalowRequete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $bungalowRequete->execute(['id' => $demande['id_bungalow']]);
        $bungalow = $bungalowRequete->fetch();

        if ($bungalow === false) {
            $erreurs[] = 'Le bungalow demandé n’existe pas.';
        }

        $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
        $erreurs = array_merge(
            $erreurs,
            Validite::erreursR4($demande['adultes'], $nuits)
        );

        if ($bungalow !== false) {
            $erreurCapacite = $dateController->VerificationCapacite($bungalow, $demande);
            if ($erreurCapacite !== null) {
                $erreurs[] = $erreurCapacite;
            }
        }

        if ($erreurs !== []) {
            return ['erreurs' => $erreurs];
        }

        $nuitsDuSejour = Dates::nuits($demande['arrivee'], $demande['depart']);
        $nuitsHauteSaison = false;
        $nuitsNoel = false;
        foreach ($nuitsDuSejour as $nuit) {
            $nuitsHauteSaison = $nuitsHauteSaison || Saison::estHaute($nuit);
            $nuitsNoel = $nuitsNoel || Saison::estPeriodeNoel($nuit);
        }

        $nuitsMinimales = $nuitsNoel ? 5 : ($nuitsHauteSaison ? 3 : 1);
        if ($nuits < $nuitsMinimales) {
            $erreurs[] = "Le séjour doit durer au moins {$nuitsMinimales} nuit(s).";
        }

        if (!Disponibilite::estDisponible(
            $db,
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart']
        )) {
            $erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
        }

        if ($erreurs !== []) {
            return ['erreurs' => $erreurs];
        }

        $detail = [];
        $sousTotal = 0;
        foreach ($nuitsDuSejour as $nuit) {
            $coefficientSaison = Saison::coefficient($nuit);
            $coefficientWeekEnd = in_array(Dates::lire($nuit)->format('N'), ['5', '6'], true)
                ? 120
                : 100;
            $prix = intdiv(
                (int) $bungalow['prix_base'] * $coefficientSaison * $coefficientWeekEnd + 5000,
                10000
            );
            $sousTotal += $prix;
            $detail[] = [$nuit, $prix];
        }

        $remiseDuree = $nuits >= 14 ? 15 : ($nuits >= 7 ? 10 : 0);
        $remiseFidelite = 0;
        if (!$nuitsHauteSaison) {
            $sejoursTermines = $db->prepare(
                "SELECT COUNT(*)
                 FROM reservation
                 WHERE UPPER(TRIM(email)) = UPPER(TRIM(:email))
                   AND statut = 'CONFIRMEE'
                   AND depart <= :jour"
            );
            $sejoursTermines->execute([
                'email' => $demande['email'],
                'jour' => $jour,
            ]);
            $nombreSejours = (int) $sejoursTermines->fetchColumn();
            $remiseFidelite = $nombreSejours >= 5 ? 8 : ($nombreSejours >= 2 ? 5 : 0);
        }

        if ($remiseDuree >= $remiseFidelite && $remiseDuree > 0) {
            $pourcentageRemise = $remiseDuree;
            $typeRemise = 'Longue durée';
        } elseif ($remiseFidelite > 0) {
            $pourcentageRemise = $remiseFidelite;
            $typeRemise = 'Fidélité';
        } else {
            $pourcentageRemise = 0;
            $typeRemise = 'Aucune';
        }

        $montantRemise = intdiv($sousTotal * $pourcentageRemise + 50, 100);
        $net = $sousTotal - $montantRemise;
        $taxe = $demande['adultes'] * min($nuits, 7) * 2000;
        $total = $net + $taxe;
        $joursAvantArrivee = Dates::ecartJours($jour, $demande['arrivee']);
        $acompte = $joursAvantArrivee < 7
            ? $net
            : min($net, intdiv($net * 30 + 99999, 100000) * 1000);

        $descriptionRemise = $typeRemise === 'Aucune'
            ? 'Aucune'
            : $typeRemise . " ({$pourcentageRemise} %)";

        return [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', $nuits . ($nuits === 1 ? ' nuit' : ' nuits')],
                ['Sous-total', $sousTotal],
                ['Remise', $descriptionRemise],
                ['Montant de la remise', $montantRemise],
                ['Net', $net],
                ['Taxe de séjour', $taxe],
                ['Total', $total],
                ['Acompte à verser', $acompte],
            ],
            'detail' => $detail,
            'reservable' => true,
            'nuits' => $nuits,
            'sous_total' => $sousTotal,
            'remise' => $montantRemise,
            'type_remise' => $descriptionRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
        ];
    }
}
