# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** RAKOTO Andrianina
**Numéro étudiant :** ETU1
**Binôme avec :** RASOA Miora (ETU2)

# Journal d'usage de l'IA individuel

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h10 | ChatGPT, GPT-6 | Correction de ma fonction de vérification des dates pour respecter la règle R1 du TP. | Modifiée | Remplacement de `new DateTime()` par une date du jour passée en paramètre. Utilisation de `DateTime::createFromFormat()` pour vérifier le format et détecter les dates invalides. Conservation de la comparaison des dates au format `AAAA-MM-JJ`. | Vérification d'une arrivée dans le passé, d'une arrivée le jour même, d'un départ égal à l'arrivée et d'une date invalide comme le 30 février 2027. | `fc608fe` |

## Bilan personnel

1. J'ai compris pourquoi `new DateTime()` ne permettait pas de vérifier correctement une arrivée le jour même, car il prend également en compte l'heure actuelle.
2. J'ai appris à utiliser `DateTime::createFromFormat()` pour contrôler le format des dates et détecter les dates inexistantes comme le 30 février.
3. J'ai compris pourquoi la date du jour doit être passée en paramètre afin de pouvoir simuler différentes dates pendant les tests.
4. J'ai compris que le format `AAAA-MM-JJ` permet de comparer directement les dates sous forme de texte, sans devoir effectuer une conversion supplémentaire.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.