CREATE TABLE saison (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom         TEXT NOT NULL UNIQUE,
    coefficient INTEGER NOT NULL CHECK (coefficient IN (100, 120, 150))
);

CREATE TABLE periode_saison (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    saison_id   INTEGER NOT NULL REFERENCES saison(id),
    date_debut  TEXT NOT NULL, -- JJ/MM
    date_fin    TEXT NOT NULL, -- JJ/MM
    UNIQUE (saison_id, date_debut, date_fin)
);

INSERT INTO saison (nom, coefficient) VALUES
    ('haute', 150),
    ('moyenne', 120),
    ('basse', 100);

INSERT INTO periode_saison (saison_id, date_debut, date_fin)
SELECT id, '15/07', '15/09' FROM saison WHERE nom = 'haute'
UNION ALL
SELECT id, '15/12', '05/01' FROM saison WHERE nom = 'haute'
UNION ALL
SELECT id, '01/05', '14/07' FROM saison WHERE nom = 'moyenne'
UNION ALL
SELECT id, '16/09', '30/11' FROM saison WHERE nom = 'moyenne'
UNION ALL
SELECT id, '06/01', '30/04' FROM saison WHERE nom = 'basse'
UNION ALL
SELECT id, '01/12', '14/12' FROM saison WHERE nom = 'basse';