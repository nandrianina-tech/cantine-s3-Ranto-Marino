# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Herimanantsoa Nandrianina Ranto | 4893 | https://github.com/nandrianina-tech |
| Étudiant B | Raparimanana Herilanja Marino | 4916 | https://github.com/herilanjamarino-sc|

Adresse du dépôt public : https://github.com/nandrianina-tech/cantine-s3-Ranto-Marino

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur facilitent la saisie, mais ils ne garantissent pas que les données reçues par le serveur sont correctes. Un utilisateur peut les contourner ou envoyer directement des données invalides. C'est pourquoi nous effectuons aussi les validations côté serveur dans src/Reservation.php, avant d'enregistrer une réservation.
2. Cette règle est appliquée dans la méthode disponible() du fichier src/ReglesNiveau1B.php, grâce à la condition SQL statut = 'confirmee'. Ainsi, les réservations annulées ne sont pas comptabilisées dans le total des couverts. Si on oubliait cette condition, la réservation annulée de Mme Hanta serait encore comptée et pourrait faire croire que la capacité maximale est atteinte. Une nouvelle réservation pourrait alors être refusée à tort.
3. Un ordre fixe permet d'obtenir un résultat prévisible et d'afficher en priorité la première erreur rencontrée. Par exemple, si un utilisateur saisit un nom vide et une date de début invalide, R1 est vérifiée avant R2. Le message affiché sera donc celui de R1 : « Nom du client invalide ». Les autres règles ne sont vérifiées que si les précédentes sont respectées.

### Niveau 2

1. 
2. 
3. 
