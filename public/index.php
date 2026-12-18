<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\DateController;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Util;
use Bungalows\UtilDate;
use Bungalows\Validite;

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
    $db = Base::ouvrir();
    $erreurs = [];
    $resultat = null;
    $message = null;

    $dateController = new DateController();
    $erreurDate = $dateController->VerificationDate($d, $jour);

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

    if ($erreurs === []) {
        $detail = [];
        $sousTotal = 0;
        $utilDate = new UtilDate($db);

        foreach (Dates::nuits($d['arrivee'], $d['depart']) as $nuit) {
            $prixNuit = Util::calculerPrixNuit(
                (int) $bungalow['prix_base'],
                $utilDate->getCoefficientSaison($nuit),
                Util::getCoefficientWeekEnd($nuit)
            );
            $detail[] = [$nuit, $prixNuit];
            $sousTotal += $prixNuit;
        }

        $nombreNuits = count($detail);
        $remise = Util::calculerRemiseLongueDuree($nombreNuits, $sousTotal);
        $net = $sousTotal - $remise['montant'];
        $lignes = [
            ['Nombre de nuits', $nombreNuits . ($nombreNuits > 1 ? ' nuits' : ' nuit')],
            ['Sous-total', $sousTotal],
            [
                $remise['pourcentage'] > 0
                    ? 'Remise longue durée (' . $remise['pourcentage'] . ' %)'
                    : 'Remise',
                $remise['pourcentage'] > 0 ? $remise['montant'] : 'Aucune (0 %)',
            ],
            ['Net provisoire (avant fidélité)', $net],
        ];

        $resultat = [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
        ];
        $message = [
            'type' => 'ok',
            'texte' => 'Demande acceptable — devis provisoire avant fidélité, taxe et acompte.',
        ];
    } elseif ($erreurs !== []) {
        $resultat = ['erreurs' => $erreurs];
    }

    page([
        'saisie' => $d,
        'jour' => $jour,
        'resultat' => $resultat,
        'message' => $message,
    ]);
});
// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
