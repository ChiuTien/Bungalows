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

