# CovoitGo

Application web de covoiturage : publier des trajets, rechercher une destination, réserver des places et laisser des avis.

Auteur : Abdellah Eltrach

## Fonctionnalités

- Inscription, connexion et déconnexion (sessions PHP)
- **Conducteur** : publier, modifier et supprimer ses trajets, voir les réservations reçues, les confirmer ou les refuser
- **Passager** : rechercher un trajet par ville de départ et d'arrivée, réserver des places, voir ses réservations, les annuler, laisser un avis après un trajet effectué
- **Visiteur** : consulter les trajets et les avis

Règles du projet :

- Un conducteur ne peut pas réserver son propre trajet.
- On ne peut pas réserver plus de places qu'il n'en reste.
- Seul un passager avec une réservation confirmée sur un trajet terminé peut laisser un avis.
- Les mots de passe sont hachés (`password_hash`), jamais stockés en clair.

## Technologies

- PHP 8.3 (MySQLi, requêtes préparées)
- MySQL 8.0
- HTML, Tailwind CSS (CDN) et JavaScript
- Docker et Docker Compose (Apache, MySQL, phpMyAdmin)

## Diagrammes

### Diagramme de cas d'utilisation

![Diagramme de cas d'utilisation](doc/UML.png)

### ERD (4 tables : users, trips, reservations, reviews)

![ERD](doc/ERD.png)

## Structure du projet

```
CovoitGo/
├── actions/            # traitements PHP des formulaires
├── components/         # header et footer
├── config/             # connexion à la base de données
├── database/           # scripts SQL
├── doc/                # diagrammes (ERD.png, UML.png)
├── func/               # fonctions utiles (session, messages, sécurité)
├── js/                 # JavaScript
├── .env                # identifiants de la base (non versionné)
├── .gitignore
├── docker-compose.yml
├── dockerfile
├── index.php           # liste et recherche des trajets
├── login.php           # connexion
├── register.php        # inscription
├── trip.php            # détail d'un trajet, réservation, avis
├── trip_form.php       # publier ou modifier un trajet
├── my_trips.php        # mes trajets
├── reservations.php    # mes réservations et réservations reçues
└── README.md
```

## Lancement avec Docker Compose

Prérequis : Docker et Docker Compose.

1. Cloner le projet :
   ```bash
   git clone <url-du-depot>
   cd CovoitGo
   ```
2. Créer le fichier `.env` à la racine s'il n'existe pas (les identifiants de la base sont à reprendre dans `docker-compose.yml`).
3. Lancer le projet :
   ```bash
   docker compose up --build
   ```
4. Ouvrir dans le navigateur :
   - Application : http://localhost:8080
   - phpMyAdmin : http://localhost:8081

La base de données est créée et remplie automatiquement au premier lancement avec les scripts du dossier `database/`.

Pour arrêter le projet :

```bash
docker compose down
```

Pour tout réinitialiser (supprimer la base) puis relancer :

```bash
docker compose down -v
docker compose up --build
```

## Comptes de test

Mot de passe de tous les comptes : `123456`

| Nom | Email | Rôle dans les données de test |
|---|---|---|
| Youssef Amrani | youssef@covoitgo.test | Conducteur |
| Nadia Fassi | nadia@covoitgo.test | Conductrice |
| Karim Benali | karim@covoitgo.test | Conducteur et passager |
| Salma Idrissi | salma@covoitgo.test | Passagère |
| Omar Tazi | omar@covoitgo.test | Passager |