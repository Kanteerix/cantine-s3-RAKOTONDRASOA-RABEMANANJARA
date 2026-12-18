# Journal de travail : ETU4662

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAKOTONDRASOA Anjaranirina Kanto Princia
- **Numéro d'étudiant** : ETU4662
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Kanteerix/cantine-s3-RAKOTONDRASOA-RABEMANANJARA.git
- **Binôme** : RABEMANANJARA Fifaliana Fanjaniaina

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18/12/2026 15:10 | T1-T2 : Validation de R1 et R2 | 8ca63bb | Verifie | A|
| 18/12/2026 16:19 | Jeux d'essai niveau 1 | Pas de commit, local | A (R1-R2) et B(R2-R3)| A (Pour les jeux de test, dans la liste deroulante, il n'y a pas de menu poulet), B(?)|
| | | | | |
| | | | | |
| | | | | |
| | | | | |
| | | | | |


## Difficultés rencontrées
- Certaines syntaxes sont un peu dures a comprendre
- 


## Apprentissages
- Je comprends les lignes :
```php
Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
``` 
Ca affiche l'accueil.php
- Je comprends la route(lien, premiere argument), c'est comme dans Servlet doGet() et doPost() 
(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)