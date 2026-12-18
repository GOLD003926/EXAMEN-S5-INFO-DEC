# Journal de bord individuel

**Nom et prénom :** RAFANOMEZANTSOA JEAN JACQUES GOLDMAN
**Numéro étudiant :** ETU3926
**Binôme avec :** RAKOTONDRANJATO TIANA NANDRANDRAINA (ETU3890)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure | Niveau | Tâche réalisée                                                      | Hash du commit | Jeu d'essai vérifié | Remarque |
| --- | ------------- | ------ | ------------------------------------------------------------------- | -------------- | ------------------- | -------- |
| 0   | 18/12 13h12   | 1      | Validation R1, R3 et R4 (dates, capacité, adultes, durée maximale). | `80565f6`      |                     |          |
| 1   | 18/12 13h25   | 1      | Ajout de la route de devis niveau 1                                 | `040faa2`      |                     |          |
| 2   | 18/12 13h46   | 2      | Calcul des prix par nuit                                            | `a2bd47a`      |                     |          |
| 3   | 18/12 13h55   | 2      | Integration du devis niveau 2                                       | `e59ae6e`      |                     |          |
| 4   | 18/12 14h05   | 2      | fix tarification nuit error parenthese kely                         | `f417f8b`      |                     |          |
| 5   | 18/12 14h20   | 3      | Ajout du calcul des annulations                                     | `c5e8fc9`      |                     |          |
| 6   | 18/12 14h31   | 3      | Ajout des routes de réservation et annulation                       | `ccc5074`      |                     |          |
| 7   | 18/12 14h40   | 3      | fix annulation erreur dans route                                    | `fc715dd`      |                     |          |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `b1f4550` | J'ai regardé la requête de disponibilité et le cas où un client arrive le jour du départ d'un autre. Les périodes ne se chevauchent pas dans ce cas, donc je n'ai pas demandé de correction. | `a27f9c1` |
| 2      | `79603fc` | En relisant le devis, j'ai vérifié que les remises ne s'additionnent pas et que l'acompte reste plafonné au net. On a aussi repéré une petite erreur de parenthèse dans le calcul du prix des nuits avant de valider le niveau. | `f417f8b` |
| 3      | `d736d1f` | J'ai vérifié que la réservation prend le verrou avant le contrôle de disponibilité. La remarque qui restait concernait la route d'annulation; elle a été corrigée avant la fusion finale. | `fc715dd` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
| ------ | ------------- | ---- |
| 1      | `niveau-1`    | `a27f9c1` |
| 2      | `niveau-2`    | `af31f00` |
| 3      | `niveau-3`    | `f1a6005` |
