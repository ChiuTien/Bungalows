# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

- `Bungalows\Disponibilite` : vérifie en base les réservations confirmées et les périodes de fermeture qui chevauchent un séjour.
- `Bungalows\Validite` : produit les refus R4 sur le nombre d'adultes et la durée, à appeler après la validation des dates (R1).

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

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Pour les périodes du tableau : 10–14 et 14–16 janvier ne se chevauchent pas ; 10–14 et 13–15 se chevauchent ; 10–20 et 12–13 se chevauchent ; 10–12 et 10–12 se chevauchent. La condition est `arrivee1 < depart2` et `depart1 > arrivee2`.
2. Dans un hôtel, un client peut partir le matin et un autre arriver le même jour après le ménage. Les nuits ne sont pas communes : le premier séjour finit le jour où le suivant commence.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
