# Journal d'usage de l'IA individuel

**Nom et prénom :** RAELISON ONIMPANAHY Vanella 
**Numéro étudiant :** ETU4135
**Binôme avec :** CHIU TIEN Mandresy Christion (ETU3915)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h10 | ChatGPT, GPT-6 | Correction de ma fonction de vérification des dates pour respecter la règle R1 du TP. | Modifiée | Remplacement de `new DateTime()` par une date du jour passée en paramètre. Utilisation de `DateTime::createFromFormat()` pour vérifier le format et détecter les dates invalides. | Vérification d'une arrivée dans le passé, d'une arrivée le jour même, d'un départ égal à l'arrivée et d'une date invalide comme le 30 février 2027. | `a0e4984` |
| 2 | 12h20 | ChatGPT, GPT-6 | Explication et amélioration de la vérification de capacité du bungalow selon la règle R3. | Modifiée | Adaptation du calcul de la capacité en tenant compte du fait que deux enfants occupent une place. | Vérification avec différents nombres d'adultes et d'enfants. | `fc608fe` |
| 3 | 12h30 | ChatGPT, GPT-6 | Aide à la conception et à l'implémentation du calcul de la remise de fidélité selon R9. | Modifiée | Utilisation d'une requête SQL pour compter les séjours terminés d'un client et déterminer son pourcentage de remise. | Relecture de la requête et vérification des seuils de fidélité. | `f93f4dc` |
| 4 | 12h35 | ChatGPT, GPT-6 | Proposition d'une structure de tables pour gérer les différents types de remises sans coder les pourcentages directement en PHP. | Gardée puis adaptée | Création des tables `type_remise` et `remise`, avec insertion des seuils de remise longue durée et de fidélité. | Vérification des insertions et des relations entre les tables. | `50b0259` |
| 5 | 12h40 | ChatGPT, GPT-6 | Aide à la création d'une fonction permettant de choisir la remise applicable. | Modifiée | Comparaison des pourcentages de remise et prise en compte de la priorité à la remise longue durée en cas d'égalité. | Vérification de différents cas de comparaison entre les deux remises. | `4e12e63` |
| 6 | 12h45 | ChatGPT, GPT-6 | Explication de la règle R11 et création d'une fonction de calcul de la taxe de séjour. | Modifiée | Calcul de la taxe selon le nombre d'adultes et les sept premières nuits uniquement. | Vérification pour des séjours de moins de sept nuits et de plus de sept nuits. | `e198555` |
| 7 | 13h00 | ChatGPT, GPT-6 | Correction de la fonction de remise de fidélité pour utiliser la nouvelle structure de la table `remise`. | Modifiée | Adaptation de la requête SQL pour récupérer le pourcentage correspondant au seuil atteint par le client. | Relecture de la requête et vérification des seuils. | `c65fc75` |
| 8 | 13h10 | ChatGPT, GPT-6 | Création des fonctions de sélection de remise et de calcul du montant de remise selon R10. | Modifiée | Séparation du pourcentage de remise et du montant réellement déduit du sous-total. | Vérification du calcul du montant de remise et de la priorité en cas d'égalité. | `891125c` |
| 9 | 13h20 | ChatGPT, GPT-6 | Vérification et amélioration de la fonction de calcul de la taxe de séjour. | Modifiée | Récupération de la limite de nuits et du prix de la taxe depuis la base de données. | Relecture de la requête et vérification du calcul de la taxe. | `3043c08` |
| 10 | 13h30 | ChatGPT, GPT-6 | Aide à la création des fonctions de calcul du net, du prix total et de l'acompte selon R12. | Modifiée | Séparation des calculs du net, de la taxe et du total. Ajout de la règle d'acompte de 30 %, avec arrondi au millier supérieur et paiement intégral si l'arrivée est dans moins de sept jours. | Vérification des différents montants et des délais avant l'arrivée. | `c873a87` |
| 11 | — | ChatGPT, GPT-6 | Aide à la conception et au développement du processus de réservation. | Modifiée | Adaptation des propositions au fonctionnement de mon application et à sa structure existante. | Relecture du code et vérification du processus de réservation. | `54e6311` |
| 12 | — | ChatGPT, GPT-6 | Aide à la finalisation et à l'amélioration du module de réservation. | Modifiée | Ajustement du code de réservation selon les besoins du projet. | Relecture et vérification du fonctionnement de la réservation. | `8d9b13f` |
| 13 | — | ChatGPT, GPT-6 | Aide à la compréhension et à l'implémentation de la pénalité d'annulation. | Modifiée | Adaptation de la logique de calcul de la pénalité d'annulation aux règles du projet. | Relecture et vérification des conditions d'annulation. | `1f91757` |

## Bilan personnel

1. J'ai compris pourquoi `new DateTime()` ne permettait pas de vérifier correctement une arrivée le jour même, car il prend également en compte l'heure actuelle.
2. J'ai appris à utiliser `DateTime::createFromFormat()` pour contrôler le format des dates et détecter les dates inexistantes.
3. J'ai compris pourquoi la date du jour doit être passée en paramètre afin de pouvoir simuler différentes dates pendant les tests.
4. J'ai appris à calculer la capacité d'un bungalow en tenant compte de l'occupation des enfants.
5. J'ai compris comment déterminer une remise de fidélité à partir du nombre de séjours terminés d'un client.
6. J'ai appris à utiliser des tables de configuration pour éviter de mettre les seuils et les pourcentages de remise directement dans le code.
7. J'ai compris que les remises ne doivent pas se cumuler et qu'il faut retenir la plus élevée, avec une priorité à la remise longue durée en cas d'égalité.
8. J'ai appris à calculer la taxe de séjour indépendamment des remises, en tenant compte uniquement des adultes et des sept premières nuits.
9. J'ai compris la différence entre le sous-total, le montant de la remise, le net, la taxe et le prix total.
10. J'ai appris à calculer l'acompte selon le délai restant avant l'arrivée, avec un arrondi au millier supérieur.
11. J'ai également utilisé l'IA comme aide à la compréhension et au développement du processus de réservation et de la pénalité d'annulation. Cela m'a permis de mieux comprendre l'enchaînement des règles métier et leur traduction en code.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.