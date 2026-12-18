# Notes du binôme — Bungalows de Nosy Be

**Binôme :** RAFANOMEZANTSOA JEAN JACQUES GOLDMAN (ETU3926) et RAKOTONDRANJATO TIANA NANDRANDRAINA (ETU3890)
**Groupe / classe :** S5 INFO P18 A

## Répartition du travail

| Niveau | Personne A (ETU3926)                         | Personne B (ETU3890)                             |
| ------ | -------------------------------------------- | ------------------------------------------------ |
| 1      | Validation R1/R3/R4, intégration des routes  | Disponibilité R2                                 |
| 2      | Saisons, prix par nuit, séjour minimal R5-R7 | Remises, taxe, acompte R8-R12                    |
| 3      | Annulation R13-R14                           | Réservation atomique R15, script concurrence.php |

## Architecture choisie

| Classe              | Responsabilité                                                            |
| ------------------- | ------------------------------------------------------------------------- |
| `Validation`        | Vérifie les dates, l'adulte, la capacité et la durée maximale.            |
| `Disponibilite`     | Recherche en SQL les réservations confirmées et fermetures en conflit.    |
| `TarificationNuits` | Calcule les nuits, saisons, majorations et durée minimale.                |
| `Devis`             | Calcule remises, net, taxe, total et acompte en entiers.                  |
| `ReservationSure`   | Recalcule et enregistre sous `BEGIN IMMEDIATE`, avec commit/rollback.     |
| `Annulation`        | Calcule pénalité/remboursement/reste dû et effectue l'annulation logique. |

Interfaces publiques convenues avant implémentation : [copier ici les signatures réellement retenues et la forme des retours].

## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite                                           | Décision prise                                                                            | Comment vérifié                      |
| --- | -------- | ---------------------------------------------------- | ----------------------------------------------------------------------------------------- | ------------------------------------ |
| 1   | R1/R2    | Arrivée le jour du départ d'une autre réservation    | Acceptée : les intervalles sont semi-ouverts `[arrivée, départ)`.                         | [essai réellement exécuté]           |
| 2   | R1       | Date impossible ou format non canonique              | Refus de date; aucun autre contrôle métier n'est affiché.                                 | [essai curl réellement exécuté]      |
| 3   | R3       | Nombre impair d'enfants                              | La capacité consommée est adultes + plafond(enfants/2).                                   | [essai réellement exécuté]           |
| 4   | R5/R7/R9 | Séjour qui traverse une limite de saison             | La saison et la fidélité se déterminent nuit par nuit.                                    | [essai réellement exécuté]           |
| 5   | R10      | Pourcentages de remise égaux                         | Retenir la remise de longue durée.                                                        | [essai réellement exécuté]           |
| 6   | R11      | Séjour de plus de sept nuits                         | La taxe s'arrête aux sept premières nuits et reste hors remise.                           | [essai réellement exécuté]           |
| 7   | R12      | Arrivée dans moins de sept jours                     | Acompte égal au net entier; sinon 30 % arrondi au millier supérieur sans dépasser le net. | [essai réellement exécuté]           |
| 8   | R14      | Annulation à 13 jours avant une arrivée haute saison | Appliquer les seuils doublés; pénalité 70 %.                                              | [essai réellement exécuté]           |
| 9   | R15      | Deux demandes simultanées pour la même période       | Verrou `BEGIN IMMEDIATE` avant contrôle et insertion.                                     | [concurrence.php réellement exécuté] |

## Table de décision de l'annulation

| Jours avant arrivée                | Hors haute saison | Haute saison (seuils doublés) |
| ---------------------------------- | ----------------: | ----------------------------: |
| 14 ou plus / 28 ou plus            |               0 % |                           0 % |
| 7 à 13 / 14 à 27                   |              30 % |                          30 % |
| 2 à 6 / 4 à 13                     |              70 % |                          70 % |
| 0 à 1 / 0 à 3, ou arrivée dépassée |             100 % |                         100 % |

Pour appliquer la colonne, la saison dépend seulement de la nuit d'arrivée. « Haute saison » dans le barème signifie que l'arrivée est l'une des nuits à coefficient 150 %.

## Réponses aux questions

1. Le chevauchement existe si `arrivée1 < départ2` ET `arrivée2 < départ1`. Les bornes sont semi-ouvertes : un départ et une arrivée le même jour ne partagent aucune nuit.
2. Un client quitte le bungalow le matin et un autre peut y entrer le même jour après le ménage; la date de départ n'est pas une nuit occupée.
3. « Non cumulable » signifie que plusieurs remises admissibles ne s'additionnent pas : seule la plus forte est appliquée. « Non applicable » signifie qu'une remise n'entre même pas dans la comparaison; R9 interdit la fidélité si au moins une nuit est en haute saison. Dans C, la fidélité est admissible mais la remise longue durée supérieure gagne; dans E, la fidélité est exclue par R9.
4. La taxe porte sur les adultes pendant sept nuits au plus : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar.
5. Le 14 juillet est une arrivée en saison moyenne, donc barème normal : 13 jours donne 30 %. Le 15 juillet est haute saison; les seuils sont doublés, et 13 jours se trouve dans le palier 4 à 13 jours, donc 70 %.
6. Une suppression ferait perdre l'historique de la réservation et les données de règlement d'annulation (pénalité, remboursement, date d'annulation); elle pourrait aussi fausser le nombre de séjours terminés et l'audit des opérations.
7. Sans transaction : A lit « libre », B lit « libre », A insère, B insère. `BEGIN IMMEDIATE` acquiert le verrou d'écriture avant le contrôle; B attend ou reçoit une erreur de verrou, puis refait le contrôle après la fin de A et constate l'occupation.

## Bogue le plus instructif

Symptôme : [fait constaté]. Cause : [cause réelle]. Correction : [correction réelle]. Essai qui a reproduit le bogue : [essai]. Commit de correction : [hash].

## Dépôt et livraison

Adresse publique : https://github.com/GOLD003926/EXAMEN-S5-INFO-DEC . Captures commitées : `captures/devis.png`, `captures/refus.png`, `captures/reservation.png`, `captures/annulation.png`.
