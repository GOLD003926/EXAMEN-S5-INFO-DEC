# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTONDRANJATO Tiana Nandrandraina

**Numéro étudiant :** ETU3890

**Binôme avec :** RAFANOMEZANTSOA Jean Jacques Goldman (ETU3926)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h49 | GitHub Copilot, GPT-6 Luna | M’aider à diagnostiquer un résultat de devis qui ne correspondait pas à ce que j’attendais, sans réécrire toute la classe. | Les pistes de vérification ont été gardées ; j’ai suivi les calculs étape par étape plutôt que de reprendre un bloc de code. | J’ai conservé mon implémentation et vérifié les montants en entiers ainsi que l’arrondi. | Comparaison du détail et du total avec les cas de tarification de l’énoncé. | `79603fc` |
| 2 | 14h23 | GitHub Copilot, GPT-6 Luna | M’expliquer comment éviter qu’une erreur pendant une réservation laisse une transaction ouverte ou valide une demande refusée. | Explication gardée pour corriger l’ordre de la transaction et prévoir le retour arrière en cas d’exception. | J’ai appliqué le principe à ma méthode : verrou avant le contrôle, puis commit ou rollback selon le résultat. | Réservation du même bungalow deux fois et essai de concurrence avec deux connexions. | `d736d1f` |

## Bilan personnel

1. J’ai surtout utilisé l’IA pour m’aider à comprendre et corriger des erreurs, pas pour lui demander de générer les classes du projet.
2. Les réponses m’ont donné des pistes de diagnostic ; j’ai vérifié les changements avec les règles et les essais du TP avant de les garder.
3. Je peux expliquer pourquoi il faut vérifier la disponibilité et enregistrer la réservation dans la même transaction, ainsi que l’importance du rollback si une étape échoue.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
