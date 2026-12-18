# Notes du binôme

**Binôme :** RAELISON ONIMPANAHY Vanella (A) et CHIU TIEN Mandresy Christian (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1 , R3 | R2 , R4|
| 2 | | |
| 3 | | |

## Architecture choisie

- `Bungalows\DateController` : contrôle les dates (R1) et la capacité (R3).
- `Bungalows\Disponibilite` : vérifie en base les réservations confirmées et les périodes de fermeture qui chevauchent un séjour.
- `Bungalows\Validite` : produit les refus R4 sur le nombre d'adultes et la durée, à appeler après la validation des dates (R1).
- `Bungalows\Saison` et `Bungalows\CalculateurDevis` : partagent les coefficients saisonniers et contrôlent R1 à R4, R7, puis calculent les prix, remises, taxe et acompte (R5 à R12).
- `POST /devis` : affiche les refus ou le devis détaillé.
- `Bungalows\ReservationSecurisee` : recalcule le devis dans une transaction SQLite `BEGIN IMMEDIATE`, vérifie la disponibilité puis insère la réservation avant `COMMIT`.
- `POST /reserver` : appelle cette méthode; les refus métier et les exceptions entraînent un `ROLLBACK`.
- `Bungalows\Annulation` et `POST /annuler/@id` : calculent les montants de R13/R14 puis enregistrent l'annulation logique.
- `concurrence.php` : démontre le double booking sans transaction puis lance deux réservations concurrentes protégées.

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
| 13 | R1–R4/R2 | Demande valide sur Vanille, 10–13 février | Devis calculé et bungalow disponible | Test HTTP de `POST /devis` |
| 14 | R2 | Ylang, 14–16 janvier (réservation existante) | Refusé comme indisponible | Test HTTP de `POST /devis` |
| 15 | R5/R6 | Vanille, vendredi 5 février 2027 | 216 000 Ar : prix de base avec majoration week-end | Exemple de tarification |
| 16 | R7 | Séjour du 24 au 27 décembre | Refusé : 5 nuits minimum | Test de `CalculateurDevis` |
| 17 | R9/R10 | Fidélité 8 % et longue durée 10 % | La remise longue durée seule s'applique | Exemple C |
| 18 | R11 | 14 nuits, 2 adultes | Taxe plafonnée à 28 000 Ar | Exemple F |
| 19 | R12 | Arrivée à moins de 7 jours | Acompte égal au net | Exemple G |
| 20 | R15 | Deux processus réservent les mêmes dates | Un seul succès; le second voit l'indisponibilité après le verrou | `php concurrence.php` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 0 % | 28 jours ou plus : 0 % |
| 7 à 13 | 30 % | 14 à 27 jours : 30 % |
| 2 à 6 | 70 % | 4 à 13 jours : 70 % |
| 0 ou 1, ou arrivée dépassée | 100 % | 0 à 3 jours, ou arrivée dépassée : 100 % |

## Réponses aux questions

1. Pour les périodes du tableau : 10–14 et 14–16 janvier ne se chevauchent pas ; 10–14 et 13–15 se chevauchent ; 10–20 et 12–13 se chevauchent ; 10–12 et 10–12 se chevauchent. La condition est `arrivee1 < depart2` et `depart1 > arrivee2`.
2. Dans un hôtel, un client peut partir le matin et un autre arriver le même jour après le ménage. Les nuits ne sont pas communes : le premier séjour finit le jour où le suivant commence.
3. En C, la remise fidélité existe mais est inférieure à la remise longue durée, donc R10 ne la cumule pas. En E, une nuit est en haute saison : R9 rend la remise fidélité non applicable, avant même la comparaison de R10.
4. La taxe ne porte que sur les sept premières nuits : `2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar`.
5. Le 14 juillet est en saison moyenne : à 13 jours, la pénalité est de 30 %. Le 15 juillet est en haute saison : les seuils doublent, et 13 jours tombe dans le palier 4–13 jours à 70 %.
6. Un `DELETE` ferait perdre l'historique de la réservation ainsi que les montants/dates de son annulation, notamment la pénalité et le remboursement.
7. Sans verrou, A vérifie libre, B vérifie libre, A insère, puis B insère. `BEGIN IMMEDIATE` prend le verrou d'écriture avant le contrôle : B attend la fin de A, puis relit la disponibilité et refuse l'insertion chevauchante.

## Bogue le plus instructif

Une vérification de disponibilité seule ne garantit pas la réservation : deux clients peuvent tous deux lire « libre ». La correction est de refaire le contrôle sous `BEGIN IMMEDIATE` et de garder le verrou jusqu'à l'insertion et au `COMMIT`.
