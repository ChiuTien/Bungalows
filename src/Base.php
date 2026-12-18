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
        self::migrerSaisons($db);
        return $db;
    }

    /** Base en mémoire avec le schéma et les périodes de saison, sans données de démonstration. */
    public static function enMemoire(): PDO
    {
        $db = self::connexion('sqlite::memory:');
        $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
        self::migrerSaisons($db);
        return $db;
    }

    private static function migrerSaisons(PDO $db): void
    {
        $existe = $db->query(
            "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'saison'"
        )->fetchColumn();

        if ($existe !== false) {
            return;
        }

        $sql = file_get_contents(self::RACINE . '/01-migration-M.sql');
        if ($sql === false) {
            throw new \RuntimeException('Impossible de lire la migration des saisons.');
        }

        $db->exec($sql);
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
