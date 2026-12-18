# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAELISON ONIMPANAHY Vanella
**Numéro étudiant :** ETU004135
**Binôme avec :** CHIU TIEN Mandresy Christian (ETU003914)
## Mode d'emploi
1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 11h32 | 1 | Création du journal | `a307c6c` | | |
| 1 | 18/12 11h44 | 1 | Création de la fonction de vérification des dates | `a0e4984` | Arrivée 18/12 → départ 22/12 | |
| 2 | 18/12 12h11 | 1 | Création de la fonction de vérification de capacité | `fc608fe` | Arrivée 18/12 → départ 22/12 | |
| 3 | 18/12 | 2 | Création de la fonction de calcul de la remise de fidélité | `f93f4dc` | | |
| 4 | 18/12 | 2 | Création des tables `type_remise` et `remise` et insertion des seuils de remise | `50b0259` | | |
| 5 | 18/12 | 2 | Création de la fonction de sélection de la remise applicable | `4e12e63` | | |
| 6 | 18/12 | 2 | Création de la fonction de calcul de la taxe de séjour | `e198555` | | |
| 7 | 18/12 | 2 | Modification de la fonction `remiseFidelite` pour récupérer le pourcentage depuis la table `remise` | `c65fc75` | | |
| 8 | 18/12 | 2 | Création des fonctions `choisirRemise` et `calculerMontantRemise` | `891125c` | | |
| 9 | 18/12 | 2 | Modification et correction de la fonction `calculerTaxe` | `3043c08` | | |
| 10 | 18/12 | 2 | Création des fonctions `calculerAcompte`, `calculNet` et `calculPrixTotal` | `c873a87` | | |
| 11 | 18/12 | 2 | Développement des fonctionnalités de réservation | `54e6311` | | |
| 12 | 18/12 | 2 | Finalisation et modifications du module de réservation | `8d9b13f` | | |
| 13 | 18/12 | 2 | Implémentation de la pénalité d'annulation | `1f91757` | | |
| 14 | 18/12 | 2 | Mise à jour du journal | `48a5d58` | | |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `3c5f605` | pas de remarque | `114724b` |
| 2 | `296e578` | le R4 est assez simple | `90a7e4c` |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `5b15698` |
| 2 | `niveau-2` | `bcafdf8`|
| 3 | `niveau-3` |`8d9b13f` |
(R5) | `e90d41b` | 1er mai, 14 juillet, 15 décembre | Haute saison de fin d'année : `ou`, pas `et` |
| 5 | 18/12 12h50 | 2 | Prix d'une nuit, week-end, arrondi entier (R6) | `18f7a5d` | Vanille vendredi 5 février : 216 000 | Calcul en entiers, plus de `float` |

