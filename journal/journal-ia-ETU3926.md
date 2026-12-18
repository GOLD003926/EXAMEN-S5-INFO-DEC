# Journal d'usage de l'IA individuel

**Nom et prénom :** RAFANOMEZANTSOA JEAN JACQUES GOLDMAN  
**Numéro étudiant :** ETU3926  
**Binôme avec :** RAKOTONDRANJATO TIANA NANDRANDRAINA (ETU3890)

## Journal

J'ai surtout utilisé l'assistant pour comprendre et corriger des erreurs rencontrées en travaillant. J'ai comparé les pistes proposées avec mon code et les consignes, puis appliqué les corrections nécessaires.

|  N° | Heure | Outil et modèle                         | Demande (résumé en une phrase)                                                                         | Réponse : gardée, modifiée ou rejetée                                                              | Mes modifications                                                                                                                                                    | Vérification faite                                                                                                                      | Hash du commit |
| --: | ----- | --------------------------------------- | ------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------- | -------------- |
|   1 | 14h06 | Assistant IA (ChatGPT, modèle non noté) | Comprendre l'erreur PHP dans le calcul du jour de la semaine pour appliquer la majoration du week-end. | Gardée puis appliquée au code existant.                                                            | J'ai créé une variable `DateTimeImmutable` avant d'appeler `format("N")`; le calcul du coefficient saison/week-end est resté le mien.                                | J'ai vérifié que le calcul du jour de la semaine ne déclenche plus l'erreur et contrôlé le prix du cas de nuit de week-end de l'énoncé. | `f417f8b`      |
|   2 | 14h39 | Assistant IA (ChatGPT, modèle non noté) | Déboguer le refus/erreur de la route d'annulation et vérifier où placer le début de transaction.       | Modifiée : j'ai gardé l'explication, puis adapté la route et la gestion de transaction à mon code. | J'ai converti l'identifiant reçu par la route en entier et déplacé `beginTransaction()` dans le `try` afin que le traitement d'erreur puisse annuler la transaction. | J'ai repris l'essai d'annulation avec un identifiant de réservation et vérifié le message rendu par la page.                            | `fc715dd`      |

## Bilan personnel

1. L'assistant m'a surtout servi à localiser deux erreurs précises. J'ai vérifié les changements dans les fichiers et les ai adaptés au code déjà écrit, au lieu de remplacer les classes par une solution générée en bloc.
2. J'ai mieux compris qu'une erreur de syntaxe autour d'un objet et d'un cast peut se corriger en séparant la création de l'objet de l'appel à sa méthode.
3. Pour l'annulation, j'ai retenu que le début de transaction doit être dans le bloc protégé par `try`, afin que le chemin d'erreur puisse faire un rollback.

## Déclaration

- [x] Ce journal décrit les usages de l'IA qui ont influencé les corrections mentionnées.
- [x] Je peux expliquer les modifications et le code livré.
