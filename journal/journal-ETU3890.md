# Journal de bord individuel

**Nom et prénom :** RAKOTONDRANJATO Tiana Nandrandraina
**Numéro étudiant :** ETU3890
**Binôme avec :** RAFANOMEZANTSOA Jean Jacques Goldman (ETU3926)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 13h17 | 1 | Ajout du contrôle de disponibilité | `b1f4550` | | |
| 1 | 18/12 13h30 | 1 | Intégration du niveau 1 | `ef4c59f` | | Mety tsara le validation |
| 2 | 18/12 13h48 | 2 | Calcul du devis complet | `79603fc` | | |
| 3 | 18/12 14h02 | 2 | Intégration du niveau 2 | `2064c54` | | Misy erreur kely eo amle calcule de devis |
| 4 | 18/12 14h22 | 3 | Ajout de la réservation transactionnelle | `d736d1f` | | |
| 5 | 18/12 14h25 | 3 | Ajout de la démonstration de concurrence | `04e9410` | | |
| 6 | 18/12 14h35 | 3 | Intégration du niveau 3 | `0c95454` | | Misy erreur kely eo amle annulation |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `80565f6` | J’ai vérifié les refus pour les dates et la capacité : les messages sont clairs, et je n’ai rien relevé qui demande une correction. | — |
| 2 | `e59ae6e` | En testant le prix d’une nuit de week-end, j’ai repéré un plantage au calcul du jour de la semaine. Je lui ai signalé qu’il fallait d’abord créer la date, puis appeler `format()` ; le correctif règle le problème. | `f417f8b` |
| 3 | `ccc5074` | En testant l’annulation, j’ai remarqué que l’identifiant de la route devait être converti explicitement. J’ai aussi signalé que `beginTransaction()` était avant le `try` ; il a corrigé ces deux points. | `fc715dd` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `a27f9c1` |
| 2 | `niveau-2` | `af31f00` |
| 3 | `niveau-3` | `f1a6005` |
