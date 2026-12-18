# Notes du binôme — Bungalows de Nosy Be

**Binôme :** RAFANOMEZANTSOA Jean Jacques Goldman (ETU3926) et RAKOTONDRANJATO Tiana Nandrandraina (ETU3890)  
**Groupe / classe :** S5 INFO P18 A

## Répartition du travail

| Niveau | ETU3926 | ETU3890 |
|---|---|---|
| 1 | Validation des dates, capacité et durée (R1, R3, R4), puis intégration de la route de devis | Disponibilité et requête SQL (R2) |
| 2 | Prix par nuit, saisons, week-end et durée minimale (R5-R7) | Remises, taxe et acompte (R8-R12) |
| 3 | Annulation et pénalité (R13-R14), intégration des routes | Réservation avec transaction (R15) et script `concurrence.php` |

On a gardé cette répartition pendant les trois niveaux. Après chaque partie, l'autre a relu le résultat et on a corrigé les problèmes repérés avant de passer au niveau suivant.

## Architecture choisie

Les routes de `public/index.php` récupèrent la demande, appellent les classes métier et transmettent le résultat à la vue `accueil.php`. Les calculs et les accès à la base restent dans `src/`.

| Classe | Rôle et résultat principal |
|---|---|
| `Validation` | Vérifie les dates, le bungalow, le nombre d'adultes et la capacité; retourne une liste de refus. |
| `Disponibilite` | Compte en SQL les réservations confirmées et les fermetures en conflit; retourne `true` si le séjour est libre. Accepte un identifiant de réservation à ignorer. |
| `TarificationNuits` | Produit la liste des nuits, leur prix, le sous-total, les saisons rencontrées et le minimum de nuits requis. |
| `Devis` | À partir des nuits calculées, choisit la remise, calcule le net, la taxe et l'acompte; retourne les lignes destinées à l'affichage et les montants à enregistrer. |
| `ReservationSure` | Revalide la demande, vérifie la disponibilité et enregistre le devis dans une transaction commencée par `BEGIN IMMEDIATE`; annule la transaction en cas d'échec. |
| `Annulation` | Vérifie qu'une annulation est permise, calcule la pénalité et le remboursement, puis conserve la réservation avec le statut `ANNULEE`. |

Les principales interfaces utilisées sont :

```text
Validation::verifier(PDO $db, array $demande, string $jour): array       // liste d'erreurs
Disponibilite::estLibre(PDO $db, int $id, string $arrivee, string $depart, ?int $ignorerId = null): bool
TarificationNuits::calculer(PDO $db, array $demande, string $jour): array
Devis::calculer(PDO $db, array $demande, string $jour, array $tarifs): array
ReservationSure::reserver(PDO $db, array $demande, string $jour): array  // ok et message
Annulation::annuler(PDO $db, int $id, string $jour): array               // ok et message
```

Les montants sont gardés en ariary entiers. La date simulée passe aux méthodes métier comme paramètre; les règles ne relisent pas l'horloge au milieu d'un calcul.

## Cas limites repérés et vérifiés

| N° | Exigence | Cas essayé | Décision | Vérification |
|---:|---|---|---|---|
| 1 | R1/R2 | Ylang, 16 → 18 janvier 2027, alors que la réservation précédente se termine le 16 | Accepté : le départ n'est pas une nuit occupée. | Essai du niveau 1; comparer avec Ylang 13 → 15 janvier, qui partage une nuit et est refusé. |
| 2 | R1 | Date impossible, par exemple le 30 février 2027 | Refus de date; les autres contrôles métier ne sont pas affichés. | Requête `curl`, car le champ HTML de type date ne permet pas toujours de saisir cette valeur. |
| 3 | R3/R4 | Vanille, 2 adultes et 5 enfants | Refus : les enfants occupent `plafond(5/2)`, donc 5 places au total pour une capacité de 4. | Essai de capacité du niveau 1; le cas 2 adultes et 4 enfants est accepté. |
| 4 | R5/R6 | Vanille, nuit du vendredi 5 février 2027 | Prix de 216 000 Ar : le vendredi reçoit la majoration week-end, même en basse saison. | Comparaison avec le prix de 180 000 Ar du jeudi 4 février dans les exemples de l'énoncé. |
| 5 | R9/R10 | Client fidèle, séjour de 7 nuits sans haute saison | La remise longue durée de 10 % gagne sur la remise de fidélité de 8 %; les deux ne s'additionnent pas. | Exemple C du niveau 2. |
| 6 | R11 | Séjour de 14 nuits pour deux adultes | Taxe plafonnée à 28 000 Ar : `2 × 7 × 2 000`. | Exemple F du niveau 2. |
| 7 | R12 | Arrivée dans moins de 7 jours | Acompte égal au net entier, sans ajouter la taxe. | Exemple G du niveau 2, avec date simulée du 26 février 2027. |
| 8 | R14 | Annulation d'une arrivée en haute saison 13 jours avant | Les seuils doublés placent le cas dans le palier de 70 %. | Essai du 28 juillet 2027 dans le tableau d'annulation. |
| 9 | R15 | Deux demandes identiques, l'une après l'autre | La première est confirmée; la seconde voit la réservation existante et est refusée. | Exécution de `php concurrence.php`; le script montre aussi les deux lectures libres faites avant les insertions sans verrou. |

## Table de décision de l'annulation

La saison est déterminée par la nuit d'arrivée. En haute saison, ce sont les seuils de jours qui sont doublés; le pourcentage de chaque palier reste le même.

| Jours avant l'arrivée | Arrivée hors haute saison | Arrivée en haute saison |
|---|---:|---:|
| 14 jours ou plus | 0 % | 28 jours ou plus : 0 % |
| 7 à 13 jours | 30 % | 14 à 27 jours : 30 % |
| 2 à 6 jours | 70 % | 4 à 13 jours : 70 % |
| 0 ou 1 jour, ou arrivée dépassée | 100 % | 0 à 3 jours, ou arrivée dépassée : 100 % |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivée1 < départ2` **et** `arrivée2 < départ1`. Avec des nuits représentées par l'intervalle arrivée incluse, départ exclu, cette condition accepte un départ et une nouvelle arrivée le même jour.
2. Dans la réalité, le premier client rend le bungalow le matin et le suivant peut arriver après le ménage. Le jour du départ n'est donc pas une nuit réservée par le premier client.
3. « Non cumulable » veut dire que deux remises admissibles ne s'ajoutent pas : on garde la plus forte. « Non applicable » veut dire qu'une remise est écartée avant la comparaison. Dans l'exemple C, la fidélité est possible, mais la longue durée à 10 % gagne. Dans l'exemple E, une nuit de haute saison rend la remise de fidélité interdite par R9.
4. La taxe est de 2 000 Ar par adulte pour les sept premières nuits seulement. Pour deux adultes, le maximum est `2 × 2 000 × 7 = 28 000 Ar`, même si le séjour dure quatorze nuits.
5. Pour une arrivée le 14 juillet, 13 jours avant l'arrivée correspond au palier normal de 7 à 13 jours, donc 30 %. Le 15 juillet est une nuit de haute saison : avec les seuils doublés, 13 jours tombe dans le palier de 4 à 13 jours, donc 70 %.
6. Un `DELETE` effacerait notamment le statut et la date d'annulation, ainsi que la pénalité et le remboursement calculés. La gérante perdrait l'historique de la réservation et la trace du règlement.
7. Sans verrou, A et B peuvent tous deux lire « libre », puis insérer chacun leur réservation. `BEGIN IMMEDIATE` prend le verrou d'écriture avant le contrôle; une deuxième écriture ne peut pas s'intercaler entre le contrôle de disponibilité et l'insertion. Une fois la première transaction terminée, la seconde demande doit refaire son contrôle et constater l'occupation.

## Bogue le plus instructif

En calculant le jour de la semaine, l'expression `new DateTimeImmutable($n)->format("N")` provoquait une erreur PHP. Le problème venait de la façon dont l'objet était construit puis utilisé dans la même expression. J'ai séparé les deux étapes : créer l'objet dans `$date`, puis appeler `$date->format("N")`. Le prix de la nuit du vendredi 5 février a ensuite servi à contrôler que la majoration week-end était bien prise en compte. Correction enregistrée dans le commit `f417f8b`.

## Dépôt et éléments de livraison

Dépôt public : <https://github.com/GOLD003926/EXAMEN-S5-INFO-DEC>.

Les captures requises sont `captures/devis.png`, `captures/refus.png`, `captures/reservation.png` et `captures/annulation.png`. Elles ne sont pas présentes dans l'état du dépôt que nous avons consulté; il reste à les ajouter avant de considérer la livraison complète. Les bonus ne figurent pas non plus parmi les fichiers présents (`bonus-declencheur.sql` et la recherche de prochaine arrivée libre); ils sont facultatifs dans l'énoncé.
