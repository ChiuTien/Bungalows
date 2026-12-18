<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\ReservationSecurisee;

function connexionSQLite(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    return $db;
}

function insererSansTransaction(PDO $db, string $nomClient): void
{
    $requete = $db->prepare(
        "INSERT INTO reservation (
            id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
            net, taxe, verse, cree_le
        ) VALUES (1, :nom, :email, '2027-02-10', '2027-02-12', 2, 0, 240000, 8000, 72000, '2026-12-18')"
    );
    $requete->execute([
        'nom' => $nomClient,
        'email' => strtolower(str_replace(' ', '.', $nomClient)) . '@exemple.mg',
    ]);
}

$chemin = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($chemin === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

try {
    if (!function_exists('pcntl_fork')) {
        throw new RuntimeException('Ce script nécessite l’extension PHP pcntl.');
    }

    $db1 = connexionSQLite($chemin);
    $db2 = connexionSQLite($chemin);
    $db1->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db1->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Ylang', 2, 120000)");

    $demande = [
        'id_bungalow' => 1,
        'nom_client' => 'Client Test',
        'email' => 'client.test@exemple.mg',
        'arrivee' => '2027-02-10',
        'depart' => '2027-02-12',
        'adultes' => 2,
        'enfants' => 0,
    ];

    $libre1 = Disponibilite::estDisponible($db1, 1, $demande['arrivee'], $demande['depart']);
    $libre2 = Disponibilite::estDisponible($db2, 1, $demande['arrivee'], $demande['depart']);
    if (!$libre1 || !$libre2) {
        throw new RuntimeException('La disponibilité initiale devait être libre.');
    }

    insererSansTransaction($db1, 'Client A');
    insererSansTransaction($db2, 'Client B');

    $doubles = (int) $db1->query(
        "SELECT COUNT(*) FROM reservation
         WHERE statut = 'CONFIRMEE' AND id_bungalow = 1
           AND arrivee < '2027-02-12' AND depart > '2027-02-10'"
    )->fetchColumn();
    if ($doubles !== 2) {
        throw new RuntimeException('Le scénario sans verrou n’a pas produit le double booking attendu.');
    }
    echo "(a) Sans verrou : deux vérifications libres, puis {$doubles} réservations chevauchantes.\n";

    $db1->exec('DELETE FROM reservation');
    $db1 = null;
    $db2 = null;

    $paire = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, STREAM_IPPROTO_IP);
    if ($paire === false) {
        throw new RuntimeException('Impossible de créer la synchronisation des processus.');
    }
    $pid = pcntl_fork();
    if ($pid === -1) {
        throw new RuntimeException('Impossible de démarrer le processus concurrent.');
    }

    if ($pid === 0) {
        fclose($paire[0]);
        try {
            fread($paire[1], 2);
            $db = connexionSQLite($chemin);
            $db->exec('PRAGMA busy_timeout = 5000');
            fwrite($paire[1], 'ok');
            fflush($paire[1]);
            $resultat = ReservationSecurisee::enregistrer($db, $demande, '2026-12-18');
            file_put_contents($chemin . '.result', json_encode($resultat, JSON_THROW_ON_ERROR));
            exit(0);
        } catch (Throwable $erreur) {
            file_put_contents($chemin . '.result', json_encode(['exception' => $erreur->getMessage()]));
            exit(1);
        }
    }

    fclose($paire[1]);
    $premiereConnexion = connexionSQLite($chemin);
    $premiereConnexion->exec('BEGIN IMMEDIATE');
    $premiereReservation = ReservationSecurisee::enregistrerSousVerrou(
        $premiereConnexion,
        $demande,
        '2026-12-18'
    );
    if (!isset($premiereReservation['id'])) {
        throw new RuntimeException('La première réservation aurait dû réussir.');
    }

    fwrite($paire[0], 'go');
    fflush($paire[0]);
    fread($paire[0], 2);
    usleep(250000);
    $premiereConnexion->exec('COMMIT');
    fclose($paire[0]);
    pcntl_waitpid($pid, $statut);
    $contenu = file_get_contents($chemin . '.result');
    if ($contenu === false) {
        throw new RuntimeException('Résultat du processus concurrent manquant.');
    }
    if (!pcntl_wifexited($statut) || pcntl_wexitstatus($statut) !== 0) {
        throw new RuntimeException('La réservation concurrente a échoué : ' . $contenu);
    }
    $resultatConcurrent = json_decode($contenu, true, 512, JSON_THROW_ON_ERROR);
    $verification = connexionSQLite($chemin);
    $reservationsConfirmees = (int) $verification->query(
        "SELECT COUNT(*) FROM reservation WHERE statut = 'CONFIRMEE'"
    )->fetchColumn();

    if (
        !isset($resultatConcurrent['erreurs'])
        || !in_array('Le bungalow n’est pas disponible pour ces dates.', $resultatConcurrent['erreurs'], true)
        || $reservationsConfirmees !== 1
    ) {
        throw new RuntimeException('Le verrou n’a pas empêché le double booking concurrent.');
    }
    echo "(b) Première transaction encore ouverte : la seconde méthode attend le verrou puis refuse les dates occupées.\n";
} finally {
    foreach ([$chemin, $chemin . '-journal', $chemin . '-wal', $chemin . '-shm', $chemin . '.result'] as $fichier) {
        if (is_file($fichier)) {
            unlink($fichier);
        }
    }
}
