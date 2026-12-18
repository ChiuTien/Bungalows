CREATE TABLE taxe_sejour (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    limite_nuit INTEGER NOT NULL,
    prix_taxe INTEGER NOT NULL
);
INSERT INTO taxe_sejour (limite_nuit, prix_taxe)
VALUES (7, 2000);
