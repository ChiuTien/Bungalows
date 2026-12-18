# Notes du binôme

**Binôme :** RAELISON ONIMPANAHY Vanella (A) et CHIU TIEN Mandresy Christian (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1 , R3 | R2 , R4|
| 2 | R8 à R12 : remises, taxe et acompte (`RemiseFidelite`, tables `remise` et `taxe_sejour`) | R5 à R7 : saisons, week-end et séjour minimal (`UtilDate`, `Util`) ; branchement du calcul complet dans `POST /devis` |
| 3 | | |

## Architecture choisie

- `Bungalows\DateController` : contrôle les dates (R1) et la capacité (R3).
- `Bungalows\Disponibilite` : vérifie en base les réservations confirmées et les périodes de fermeture qui chevauchent un séjour.
- `Bungalows\Validite` : produit les refus R4 sur le nombre d'adultes et la durée, à appeler après la validation des dates (R1).
- `Bungalows\UtilDate` : retourne le coefficient de saison de chaque nuit ; `Base` applique les migrations saisonnières et tarifaires manquantes.
- `Bungalows\Util` : détermine le coefficient vendredi/samedi, calcule le prix de chaque nuit (R5-R6), contrôle le séjour minimal (R7) et fournit la remise de durée (R8).
- `Bungalows\RemiseFidelite` : compte les séjours terminés et calcule la remise retenue, la taxe, le total et l'acompte (R9-R12).
- `POST /devis` : orchestre les validations R1-R4, la disponibilité R2, le minimum R7 et le calcul complet R5-R12 ; le résultat comprend les montants et le détail nuit par nuit.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ précédent (Ylang, 16–18 janvier) | Disponible : aucune nuit commune | Test direct de `Disponibilite::estDisponible` |
| 2 | R2 | Une nuit commune (Ylang, 13–15 janvier) | Refusé : chevauchement | Test direct de `Disponibilite::estDisponible` |
| 3 | R2 | Réservation confirmée sur les mêmes dates (Ylang, 14–16 janvier) | Refusé : déjà réservé | Test direct de `Disponibilite::estDisponible` |
| 4 | R2 | Séjour dans une fermeture (Vanille, 2–4 mars) | Refusé : bungalow fermé | Test direct de `Disponibilite::estDisponible` |
| 5 | R2 | Départ le premier jour de fermeture (Vanille, 27 fév.–1er mars) | Disponible : le départ est exclu | Test direct de `Disponibilite::estDisponible` |
| 6 | R2 | Arrivée le jour de la réouverture (Vanille, 8–10 mars) | Disponible : l'arrivée est permise | Test direct de `Disponibilite::estDisponible` |
| 7 | R4 | Séjour de 30 nuits avec un adulte | Accepté : la limite est inclusive | Test direct de `Validite::erreursR4` |
| 8 | R4 | Séjour de 31 nuits | Refusé | Test direct de `Validite::erreursR4` |
| 9 | R4 | Aucun adulte | Refusé | Test direct de `Validite::erreursR4` |
| 10 | R4 | Aucun adulte et 31 nuits | Les deux refus sont renvoyés | Test direct de `Validite::erreursR4` |
| 11 | R1 | Date d'arrivée invalide avec aussi 0 adulte et plus de 30 nuits | Seul le refus de date est affiché | Test HTTP de `POST /devis` |
| 12 | R3/R4 | Capacité dépassée et séjour de plus de 30 nuits | Les deux refus sont affichés | Test HTTP de `POST /devis` |
| 13 | R1–R4/R2 | Demande valide sur Vanille, 10–13 février | « Demande acceptable » | Test HTTP de `POST /devis` |
| 14 | R2 | Ylang, 14–16 janvier (réservation existante) | Refusé comme indisponible | Test HTTP de `POST /devis` |
| 15 | R5 | 5 janvier / 6 janvier | Haute le 5, basse le 6 | Test de `UtilDate::getCoefficientSaison` avec la base initialisée par `Base::enMemoire` |
| 16 | R5 | 14 juillet / 15 juillet | Moyenne le 14, haute le 15 | Même test ; bornes de période |
| 17 | R5 | 15 septembre / 16 septembre | Haute le 15, moyenne le 16 | Même test ; bornes de période |
| 18 | R5 | 14 décembre / 15 décembre | Basse le 14, haute le 15 | Même test ; période traversant le Nouvel An |
| 19 | R5 | Date invalide (`2027-02-30`) | Rejetée comme entrée invalide | Test de `UtilDate::getCoefficientSaison` |
| 20 | R6 | Nuit jeudi, vendredi, samedi et dimanche | Seuls vendredi et samedi ont le coefficient 120 | Test de `Util::getCoefficientWeekEnd` |
| 21 | R6 | Vanille, jeudi 4 février 2027 | 180 000 Ar | Test de `Util::calculerPrixNuit` |
| 22 | R6 | Vanille, vendredi 5 février 2027 | 216 000 Ar | Test de `Util::calculerPrixNuit` |
| 23 | R6 | Vanille, vendredi 16 juillet 2027 | 324 000 Ar | Test combinant `UtilDate` et `Util` |
| 24 | R6 | Base 1 Ar en haute saison hors week-end | 2 Ar après arrondi de 1,5 | Test d'arrondi de `Util::calculerPrixNuit` |
| 25 | R7 | 24–27 décembre 2027 (3 nuits) | Refusé : 5 nuits minimum | Test HTTP de `POST /devis` |
| 26 | R7 | 14–16 juillet 2027 (2 nuits, nuit haute saison) | Refusé : 3 nuits minimum | Test HTTP de `POST /devis` |
| 27 | R7 | 20–23 décembre 2027 (3 nuits) | Accepté : minimum de 3 nuits en haute saison | Test HTTP de `POST /devis` |
| 28 | R8 | 7 nuits et 14 nuits | Remise de durée de 10 % puis 15 % | Exemples HTTP B et F |
| 29 | R9 | Faly (5 séjours terminés) et Rakoto (2), dates simulées au 18 décembre 2026 | 8 % et 5 % ; les séjours futurs et annulés ne comptent pas | Exemples HTTP D et D2 ; contrôle SQL en mémoire |
| 30 | R9 | Client fidèle avec au moins une nuit haute saison | Pas de remise fidélité, même si le client est connu | Exemple HTTP E |
| 31 | R10 | Faly a droit à 8 % mais le séjour de 7 nuits donne 10 % | La remise de durée, plus élevée, est seule retenue | Exemple HTTP C ; égalité départagée par la durée testée directement |
| 32 | R11 | 2 adultes sur 14 nuits, puis 3 adultes sur 5 nuits | Taxe plafonnée aux 7 premières nuits ; les enfants sont exonérés | Exemples HTTP F et D |
| 33 | R12 | Net de 612 000 Ar, arrivée à plus de 7 jours | 30 % arrondis au millier supérieur : 184 000 Ar | Exemple HTTP A |
| 34 | R12 | Arrivée dans moins de 7 jours | Acompte égal au net : 2 340 000 Ar | Exemple HTTP G |
| 35 | R5-R12 | Séjour du 28 décembre 2027 au 3 janvier 2028 | 6 nuits calculées, aucune remise fidélité, taxe sur 6 nuits | Exemple HTTP H |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Pour les périodes du tableau : 10–14 et 14–16 janvier ne se chevauchent pas ; 10–14 et 13–15 se chevauchent ; 10–20 et 12–13 se chevauchent ; 10–12 et 10–12 se chevauchent. La condition est `arrivee1 < depart2` et `depart1 > arrivee2`.
2. Dans un hôtel, un client peut partir le matin et un autre arriver le même jour après le ménage. Les nuits ne sont pas communes : le premier séjour finit le jour où le suivant commence.
3. « Non cumulable » (R10) signifie que les deux remises sont applicables mais qu'une seule, la plus forte, est retenue. « Non applicable » (R9) signifie qu'aucune remise de fidélité n'est calculée si au moins une nuit du séjour est en haute saison ; il ne s'agit pas de la comparer à la remise de durée.
4. La taxe est plafonnée aux sept premières nuits. Pour deux adultes, elle vaut donc `2 × 7 × 2 000 = 28 000 Ar`, même pour un séjour de 14 nuits.

## Bogue le plus instructif

- **Symptôme :** le résultat affichait encore un net provisoire, sans remise de fidélité, taxe ni acompte.
- **Cause :** les méthodes R9-R12 existaient, mais n'étaient pas appelées par `POST /devis`.
- **Cause complémentaire :** les tables de remise et de taxe n'étaient pas présentes dans toutes les bases locales.
- **Correction :** injecter la connexion PDO dans `RemiseFidelite`, appeler les calculs dans l'ordre des exigences et faire appliquer les migrations tarifaires manquantes par `Base`.
- **Vérification :** syntaxe PHP, cas ciblés en SQLite mémoire et jeux HTTP A à H.
