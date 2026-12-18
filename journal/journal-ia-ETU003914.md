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
| 2 | 18/12, 12h20 | Copilot, modèle non indiqué | Choisir entre une exception et un tableau de refus pour le contrôle R4. | J'ai retenu le retour d'un tableau : ces refus sont prévus et plusieurs règles peuvent échouer ensemble. | J'ai écrit `Validite::erreursR4` moi-même ; l'assistant m'a conseillé de retourner les erreurs plutôt que de lever une exception pour un cas attendu. | Vérifications exécutées par l'assistant : syntaxe PHP et cas 0 adulte, 30 nuits, 31 nuits, et deux refus cumulés. La méthode n'est pas encore reliée à `/devis`. | À compléter après le commit |

## Bilan personnel (à compléter avec mes propres mots)

1. J'ai demandé une version plus simple de la requête R2 après avoir trouvé la première proposition trop compliquée.
2. Pour les validations attendues, un tableau permet d'afficher plusieurs refus ensemble ; une exception convient plutôt aux erreurs imprévues.
3. R4 impose au moins un adulte et limite le séjour à 30 nuits. Je dois pouvoir expliquer la méthode avant de cocher la déclaration ci-dessous.

## Déclaration

- [x] Ce journal déclare l'usage de l'IA ayant influencé cette tâche.
- [ ] Je peux expliquer l'ensemble du code livré.
