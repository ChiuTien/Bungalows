<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
<<<<<<< HEAD
use Bungalows\Annulation;
use Bungalows\CalculateurDevis;
use Bungalows\ReservationSecurisee;
=======
use Bungalows\DateController;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\RemiseFidelite;
use Bungalows\Util;
use Bungalows\UtilDate;
use Bungalows\Validite;
>>>>>>> 4c5d5c14b340f740e9cf988ef0e81d2b93277548

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $d = demande();
    $jour = jourDuFormulaire();
<<<<<<< HEAD
    $resultat = CalculateurDevis::calculer(Base::ouvrir(), $d, $jour);
=======
    $db = Base::ouvrir();
    $erreurs = [];
    $resultat = null;
    $message = null;

    $dateController = new DateController();
    $erreurDate = Dates::lire($jour) === null
        ? 'La date du jour simulée est invalide.'
        : $dateController->VerificationDate($d, $jour);

    if ($erreurDate !== null) {
        $erreurs[] = $erreurDate;
    } else {
        $requete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $d['id_bungalow']]);
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            $erreurs[] = 'Le bungalow demandé n’existe pas.';
        } else {
            $erreurCapacite = $dateController->VerificationCapacite($bungalow, $d);
            if ($erreurCapacite !== null) {
                $erreurs[] = $erreurCapacite;
            }
        }

        $nuits = Dates::ecartJours($d['arrivee'], $d['depart']);
        $erreurs = array_merge(
            $erreurs,
            Validite::erreursR4($d['adultes'], $nuits)
        );

        if ($erreurs === []) {
            $utilDate = new UtilDate($db);
            $erreurSejour = Util::verifierSejourMinimal(
                $d['arrivee'],
                $d['depart'],
                $utilDate
            );
            if ($erreurSejour !== null) {
                $erreurs[] = $erreurSejour;
            }

            if (!Disponibilite::estDisponible(
                $db,
                $d['id_bungalow'],
                $d['arrivee'],
                $d['depart']
            )) {
                $erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
            }
        }
    }
>>>>>>> 4c5d5c14b340f740e9cf988ef0e81d2b93277548

    if ($erreurs === []) {
        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;
        $utilDate = new UtilDate($db);

        foreach (Dates::nuits($d['arrivee'], $d['depart']) as $nuit) {
            $coefficientSaison = $utilDate->getCoefficientSaison($nuit);
            if ($coefficientSaison === 150) {
                $hauteSaison = true;
            }

            $prixNuit = Util::calculerPrixNuit(
                (int) $bungalow['prix_base'],
                $coefficientSaison,
                Util::getCoefficientWeekEnd($nuit)
            );
            $detail[] = [$nuit, $prixNuit];
            $sousTotal += $prixNuit;
        }

        $nombreNuits = count($detail);
        $calculTarif = new RemiseFidelite($db);
        $remiseDuree = Util::calculerRemiseLongueDuree($nombreNuits, $sousTotal);
        $remiseFidelite = $calculTarif->remiseFidelite(
            $d['email'],
            $jour,
            $hauteSaison
        );
        $remise = $calculTarif->choisirRemise(
            $remiseDuree['pourcentage'],
            $remiseFidelite
        );
        $montantRemise = $calculTarif->calculerMontantRemise(
            $sousTotal,
            $remise['pourcentage']
        );
        $net = $calculTarif->calculNet($sousTotal, $montantRemise);
        $taxe = $calculTarif->calculerTaxe($d['adultes'], $nombreNuits);
        $total = $calculTarif->calculerPrixTotal($net, $taxe);
        $acompte = $calculTarif->calculerAcompte($net, $d['arrivee'], $jour);

        $libelleRemise = match ($remise['type']) {
            'longue_duree' => 'Remise longue durée (' . $remise['pourcentage'] . ' %)',
            'fidelite' => 'Remise fidélité (' . $remise['pourcentage'] . ' %)',
            default => 'Remise',
        };
        $lignes = [
            ['Nombre de nuits', $nombreNuits . ($nombreNuits > 1 ? ' nuits' : ' nuit')],
            ['Sous-total', $sousTotal],
            [$libelleRemise, $remise['pourcentage'] > 0 ? $montantRemise : 'Aucune (0 %)'],
            ['Net', $net],
            ['Taxe de séjour (à payer sur place)', $taxe],
            ['Total', $total],
            ['Acompte à verser', $acompte],
        ];

        $resultat = [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
        ];
        $message = [
            'type' => 'ok',
            'texte' => 'Demande acceptable — devis calculé.',
        ];
    } elseif ($erreurs !== []) {
        $resultat = ['erreurs' => $erreurs];
    }

    page([
        'saisie' => $d,
        'jour' => $jour,
        'resultat' => $resultat,
<<<<<<< HEAD
        'message' => $resultat['erreurs'] === []
            ? ['type' => 'ok', 'texte' => 'Devis calculé']
            : null,
=======
        'message' => $message,
>>>>>>> 4c5d5c14b340f740e9cf988ef0e81d2b93277548
    ]);
});

Flight::route('POST /reserver', function (): void {
    $d = demande();
    $jour = jourDuFormulaire();
    $resultat = ReservationSecurisee::enregistrer(Base::ouvrir(), $d, $jour);

    if (isset($resultat['erreurs'])) {
        page([
            'saisie' => $d,
            'jour' => $jour,
            'resultat' => ['erreurs' => $resultat['erreurs']],
        ]);
        return;
    }

    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation n°' . $resultat['id'] . ' enregistrée. Acompte versé : '
                . number_format($resultat['devis']['acompte'], 0, ',', ' ') . ' Ar.',
        ],
    ]);
});
Flight::route('POST /annuler/@id', function (string $id): void {
    $jour = jourDuFormulaire();
    $resultat = Annulation::annuler(Base::ouvrir(), (int) $id, $jour);

    if (isset($resultat['erreur'])) {
        page([
            'jour' => $jour,
            'message' => ['type' => 'erreur', 'texte' => $resultat['erreur']],
        ]);
        return;
    }

    $ar = static fn (int $montant): string => number_format($montant, 0, ',', ' ') . ' Ar';
    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation annulée. Pénalité : ' . $ar($resultat['penalite'])
                . ', remboursement : ' . $ar($resultat['remboursement'])
                . ', reste dû : ' . $ar($resultat['reste_du']) . '.',
        ],
    ]);
});

Flight::start();
