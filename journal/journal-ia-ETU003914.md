# Journal d'usage de l'IA individuel

**Nom et prénom :** CHIU TIEN Mandresy Christian
**Numéro étudiant :** ETU003914
**Binôme avec :** RAELISON ONIMPANAHY Vanella (ETU004135)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12, 11h41–12h00 | Copilot, modèle non indiqué | Comprendre la règle R2 et choisir une façon conforme au TP de vérifier les réservations et fermetures qui chevauchent. | J'ai questionné la logique, vérifié où le TP exige SQL et demandé une version plus simple après la première proposition. | L'assistant a rédigé et ajusté la méthode et les réponses dans `NOTES.md`. Ma contribution a été de demander des explications et une simplification, puis de valider l'approche proposée. | Vérifications exécutées par l'assistant : `php -l`, six cas R2 et l'option d'ignorer une réservation. Les résultats m'ont été communiqués. | `80918e1` |
| 2 | 18/12, 12h20 | Copilot, modèle non indiqué | Choisir entre une exception et un tableau de refus pour le contrôle R4. | J'ai retenu le retour d'un tableau : ces refus sont prévus et plusieurs règles peuvent échouer ensemble. | J'ai écrit `Validite::erreursR4` moi-même ; l'assistant m'a conseillé de retourner les erreurs plutôt que de lever une exception pour un cas attendu. | Vérifications exécutées par l'assistant : syntaxe PHP et cas 0 adulte, 30 nuits, 31 nuits, et deux refus cumulés. La méthode n'est pas encore reliée à `/devis`. | `da6bf19` |
| 3 | 18/12, 12h40 | Copilot, modèle non indiqué | Terminer le branchement des contrôles R1–R4 et R2 dans la route `POST /devis`. | L'assistant a complété la route commencée et relié les contrôles selon l'ordre du TP. | L'assistant a modifié `index.php` et ajouté le namespace/import `DateTime` à `DateController.php` pour le chargement PSR-4. | Vérifications exécutées par l'assistant : syntaxe PHP et requêtes HTTP pour succès, date invalide seule, refus R3/R4 cumulés et indisponibilité. | `3c5f605` |
| 4 | 18/12, 14h31–14h50 | Copilot, modèle non indiqué | Corriger `UtilDate::getCoefficientSaison` et rendre la migration R5 disponible via l'initialisation de la base. | L'assistant a corrigé la validation de date et la comparaison chronologique mois-jour, puis a intégré l'application conditionnelle de la migration dans `Base`. | L'assistant a modifié `UtilDate.php`, `Base.php`, `NOTES.md` et ce journal. | `php -l` réussi ; 13 dates (bornes de saison et Nouvel An) ainsi qu'une date invalide testées ; six périodes chargées par `Base::enMemoire`. | `ecc53fd` |
| 5 | 18/12, 15h08–15h17 | Copilot, modèle non indiqué | Corriger le calcul du coefficient week-end et du prix par nuit de R6, sans commentaires dans le code. | L'assistant a corrigé le dimanche compté à tort comme week-end, ajouté le rejet des dates et coefficients invalides, et conservé l'arrondi demandé. | L'assistant a modifié `Util.php`, documenté les tests et mis à jour les journaux. | `php -l` réussi ; jeudi/vendredi/samedi/dimanche, exemples 180 000/216 000/324 000 Ar, arrondi de 1,5 Ar et date invalide testés. | `ff96910` |
| 6 | 18/12, 15h38–15h48 | Copilot, modèle non indiqué | Corriger la méthode R7, la brancher dans `/devis` et vérifier les séjours minimaux. | L'assistant a ajouté la validation des dates, la détection des nuits de Noël/haute saison et le refus lorsque la durée est sous le minimum. | L'assistant a corrigé `Util::verifierSejourMinimal` et modifié `index.php`, `NOTES.md` et ce journal. | Tests HTTP réussis : 24–27 décembre refusé, 14–16 juillet refusé, 20–23 décembre accepté ; dates invalides testées directement. | `6dda0ee` |
| 7 | 18/12, 16h43 | Copilot, modèle non indiqué | Relier R5-R12 au calcul de `POST /devis`, vérifier les exemples A-H et compléter les journaux. | Les calculs ont été reliés dans l'ordre des exigences ; les règles de fidélité, de choix de remise, de taxe et d'acompte sont exécutées sur le même devis. | L'assistant a modifié `Base.php`, `RemiseFidelite.php`, `public/index.php`, `NOTES.md` et les journaux. | Syntaxe PHP, cas ciblés SQLite mémoire, coupure exacte à 7 jours et exemples HTTP A-H vérifiés. | `f7cb39e` |

## Bilan personnel (à compléter avec mes propres mots)

1. J'ai demandé une version plus simple de la requête R2 après avoir trouvé la première proposition trop compliquée.
2. Pour les validations attendues, un tableau permet d'afficher plusieurs refus ensemble ; une exception convient plutôt aux erreurs imprévues.
3. R4 impose au moins un adulte et limite le séjour à 30 nuits. Je dois pouvoir expliquer la méthode avant de cocher la déclaration ci-dessous.
4. Les montants sont calculés en entiers pour éviter les erreurs d'arrondi : `intdiv` sert pour l'arrondi à l'ariary (0,5 vers le haut) et pour l'arrondi de l'acompte au millier supérieur.
5. Les remises ne se cumulent pas (R10) : on retient la plus forte et la remise de longue durée gagne à égalité. La remise de fidélité n'est pas applicable si une nuit du séjour est en haute saison (R9).
6. La taxe de séjour ne porte que sur les 7 premières nuits et les enfants en sont exonérés (R11). L'acompte vaut 30 % du net arrondi au millier supérieur, ou le net entier si l'arrivée est à moins de 7 jours (R12).

## Déclaration

- [x] Ce journal déclare l'usage de l'IA ayant influencé cette tâche.
- [ ] Je peux expliquer l'ensemble du code livré.
