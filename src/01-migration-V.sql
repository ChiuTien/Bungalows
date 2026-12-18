CREATE TABLE type_remise (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE remise (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type_remise_id INTEGER NOT NULL,
    seuil INTEGER NOT NULL,
    pourcentage INTEGER NOT NULL,
    
    FOREIGN KEY (type_remise_id) REFERENCES type_remise(id)

);

-- Insertion des types de remise
INSERT INTO type_remise (nom) VALUES
('LONGUE_DUREE'),
('FIDELITE');

-- Insertion des remises
INSERT INTO remise (type_remise_id, seuil, pourcentage) VALUES
-- Remises longue durée
(1, 7, 10),
(1, 14, 15),

-- Remises de fidélité
(2, 2, 5),
(2, 5, 8);