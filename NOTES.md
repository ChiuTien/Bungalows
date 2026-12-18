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
- `POST /devis` : orchestre R1 à R4 et affiche les refus ou « Demande acceptable ».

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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
