<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Connexion SQLite fournie aux étudiants. */
final class Base
{
    private const RACINE = __DIR__ . '/..';

    /** Base de l'application (fichier data/bungalows.sqlite), créée avec les données de démonstration au premier appel. */
    public static function ouvrir(): PDO
    {
        $chemin = self::RACINE . '/data/bungalows.sqlite';
        $nouvelle = !file_exists($chemin);
        $db = self::connexion('sqlite:' . $chemin);
        if ($nouvelle) {
            $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
            $db->exec(file_get_contents(self::RACINE . '/seed.sql'));
        }
        self::appliquerMigrationsTarification($db);
        return $db;
    }

    /** Base en mémoire avec le schéma et les migrations de tarification, sans données de démonstration. */
    public static function enMemoire(): PDO
    {
        $db = self::connexion('sqlite::memory:');
        $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
        self::appliquerMigrationsTarification($db);
        return $db;
    }

    private static function appliquerMigrationsTarification(PDO $db): void
    {
        self::appliquerMigrationSiAbsente($db, 'saison', self::RACINE . '/01-migration-M.sql');
        self::appliquerMigrationSiAbsente($db, 'remise', self::RACINE . '/src/01-migration-V.sql');
        self::appliquerMigrationSiAbsente($db, 'taxe_sejour', self::RACINE . '/src/02-migration-V.sql');
    }

    private static function appliquerMigrationSiAbsente(PDO $db, string $table, string $fichier): void
    {
        $requete = $db->prepare(
            "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = :table"
        );
        $requete->execute(['table' => $table]);

        if ($requete->fetchColumn() !== false) {
            return;
        }

        $sql = file_get_contents($fichier);
        if ($sql === false) {
            throw new \RuntimeException("Impossible de lire la migration de la table {$table}.");
        }

        $db->beginTransaction();
        try {
            $db->exec($sql);
            $db->commit();
        } catch (\Throwable $erreur) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $erreur;
        }
    }

    private static function connexion(string $dsn): PDO
    {
        $db = new PDO($dsn);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON');
        return $db;
    }
}
