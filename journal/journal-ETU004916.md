# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAPARIMANANA Herilanja Marino
- **Numéro d'étudiant** : ETU4916
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/nandrianina-tech/cantine-s3-Ranto-Marino.git
- **Binôme** : Herimanantsoa Nandrianina Ranto (ETU4893)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

# Journal des tâches — Marino (B)

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:10–14:25 | T3 : création de `src/ReglesNiveau1B.php` et implémentation de R3 (vérification du délai minimal de réservation) | 8052b0b | N1-15 à N1-17 | Relu par Ranto : vérifier le calcul du délai entre la date du jour et le début de la réservation. |
| 2026-12-18 14:25–14:35 | T3 : implémentation de R4 (vérification de la capacité disponible par jour) dans `src/ReglesNiveau1B.php` | 8052b0b | N1-18 à N1-24 | Relu par Ranto : vérifier le cumul des couverts et l'exclusion des réservations annulées. |
| 2026-12-18 14:35–14:55 | T4 : intégration de mes méthodes R3 et R4 dans la classe `Reservation.php` de Ranto et tests des règles R1 et R2 | 8052b0b | N1-01 à N1-14 | Relecture croisée avec Ranto : vérifier que les validations fonctionnent correctement. |
| 2026-12-18 14:55–15:00 | Vérification finale du niveau 1 et participation à la création de l'étiquette Git `niveau-1` | 8052b0b | N1-01 à N1-24 | Validation commune avec Ranto. |

## Difficultés rencontrées

- Difficulté à calculer correctement le délai entre deux dates.
- La vérification de disponibilité devait prendre en compte chaque jour de la réservation et ne pas compter les réservations annulées.
- Solution : utiliser `DateTime` pour parcourir les jours et une requête SQL avec `SUM(couverts)` et la condition `statut = 'confirmee'`.

## Apprentissages

J'ai compris comment manipuler les dates en PHP avec `DateTime` et comment calculer un écart entre deux dates. J'ai également appris à utiliser une requête SQL avec `SUM()` pour calculer le nombre total de couverts réservés chaque jour. Je dois toujours exclure les réservations annulées lors du calcul de disponibilité.