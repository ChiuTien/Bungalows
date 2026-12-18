# Journal de bord individuel

**Nom et prénom :** CHIU TIEN Mandresy Christian
**Numéro étudiant :** ETU003914
**Binôme avec :** RAELISON ONIMPANAHY Vanella (ETU004135)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 11h25 | 1 | Creation de mon journal | `713836e` | X | X |
| 1 | 18/12 12h04 | 1 | Disponibilité (R2) : contrôle des chevauchements | `80918e1` | Ylang 14–16 janv. refusé, 16–18 accepté ; Vanille 2–4 mars refusé, 27 fév.–1er mars et 8–10 mars acceptés ; réservation ignorée testée | J'ai du susciter l'IA pour mieux comprendre ce qui etait demander |
| 2 | 18/12 12h20 | 1 | Validation R4 : un adulte minimum et 30 nuits maximum | `da6bf19` | 1 adulte/30 nuits accepté ; 0 adulte et 31 nuits refusés séparément et ensemble | Tests exécutés avec l'assistant ; contrôle pas encore relié à `/devis` |
| 3 | 18/12 12h40 | 1 | Branchement des contrôles R1–R4 et R2 dans `POST /devis` | `3c5f605` | Demande valide acceptée ; date invalide seule ; refus R3/R4 cumulés ; bungalow indisponible refusé | Tests HTTP exécutés avec l'assistant ; calcul du devis et réservation hors périmètre de ce niveau |
| 4 | 18/12 14h46 | 2 | R5 : coefficient de saison selon les dates et migration des périodes | `ecc53fd` | 13 dates testées aux bornes des saisons, au Nouvel An et une date invalide | Migration chargée par `Base::enMemoire` ; tests exécutés avec l'assistant |
| 5 | 18/12 15h16 | 2 | R6 : coefficient week-end et calcul du prix d'une nuit | `ff96910` | Jeudi, vendredi, samedi, dimanche ; exemples à 180 000, 216 000 et 324 000 Ar ; arrondi de 1,5 Ar | Tests exécutés avec l'assistant ; fonctions unitaires prêtes à être utilisées dans le calcul du devis |
| 6 | 18/12 15h47 | 2 | R7 : séjour minimal intégré dans `POST /devis` | `6dda0ee` | 24–27 décembre refusé à 5 nuits minimum ; 14–16 juillet refusé à 3 nuits ; 20–23 décembre accepté | Méthode de R7 corrigée et tests HTTP exécutés avec l'assistant |
| 7 | 18/12 16h43 | 2 | Branchement du calcul complet R5-R12 dans `POST /devis` | `f7cb39e` | Jeux d'essai A à H : sous-total, remise, net, taxe, total et acompte conformes ; seuil de 7 jours vérifié | Les migrations tarifaires sont appliquées par `Base` ; syntaxe PHP, tests ciblés en SQLite mémoire et vérification HTTP effectués avec l'assistant |
| 8 | 18/12 16h50 | 2 | Finalisation du niveau 2 : relecture croisée, vérification A à H et séjours minimaux, étiquette posée | `bcafdf8` | Exemples A à H et séjours minimaux (24–27 décembre, 14–16 juillet, 20–23 décembre) conformes en HTTP sur base neuve ; `php -l` OK | `NOTES.md` complété (répartition réelle et cas limites) ; journaux mis à jour |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | fc608fe | pas de remarque | |
| 2 | c873a87 | Relecture des fonctions R8-R12 de Vanella : remises en entiers, plafond de taxe à 7 nuits, arrondi au millier supérieur et seuil de 7 jours conformes | f7cb39e |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`5b15698`|
| 2 | `niveau-2` | `bcafdf8` |
| 3 | `niveau-3` | |
