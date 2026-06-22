# ATC Services - Application de réservation VTC

## Présentation

ATC Services est une application web de réservation de transport privé développée en PHP avec une base de données MySQL avec phpMyAdmin.

Le projet permet à un client de consulter les véhicules disponibles, créer un compte, réserver un trajet et suivre ses réservations. Un administrateur peut consulter les demandes et affecter un chauffeur. Un chauffeur peut consulter les courses qui lui sont attribuées et accepter ou refuser une course.

Ce projet a été réalisé dans le cadre du BTS SIO SLAM.

## Objectifs du projet

- Créer une application web dynamique avec PHP et MySQL.
- Gérer plusieurs rôles utilisateurs : client, administrateur et chauffeur.
- Mettre en place une organisation proche du modèle MVC.
- Utiliser une base de données relationnelle.
- Appliquer des bonnes pratiques de sécurité : sessions, rôles, mots de passe hashés, requêtes préparées et protection de l'affichage.

## Technologies utilisées

- PHP
- MySQL avec phpMyAdmin
- PDO
- HTML
- CSS
- Bootstrap
- XAMPP
- phpMyAdmin
- Git / GitHub

## Rôles utilisateurs

### Visiteur

- Accéder à la page d'accueil.
- Consulter les véhicules disponibles.
- Créer un compte.
- Se connecter.

### Client

- Réserver un trajet.
- Choisir un véhicule.
- Indiquer la date, le lieu de départ, le lieu d'arrivée et le nombre de passagers.
- Consulter ses réservations.
- Voir le statut de ses demandes.
- Voir le chauffeur affecté lorsqu'une course est prise en charge.

### Administrateur

- Consulter toutes les réservations.
- Affecter un chauffeur à une réservation.
- Suivre les statuts des demandes.

### Chauffeur

- Consulter les courses qui lui sont affectées.
- Accepter une course.
- Refuser une course.

## Fonctionnalités principales

- Inscription utilisateur.
- Connexion et déconnexion.
- Gestion des sessions.
- Affichage des véhicules disponibles.
- Création d'une réservation.
- Contrôle du nombre de passagers selon la capacité du véhicule.
- Interdiction de réserver une date passée.
- Espace client avec affichage des réservations personnelles.
- Espace administrateur avec affectation d'un chauffeur.
- Espace chauffeur avec acceptation ou refus d'une course.

## Architecture du projet

Le projet est organisé avec une structure proche du modèle MVC :


ATC_services_AP2-main/
├── index.php
├── .env.example
├── .htaccess
├── bdd/
│   ├── pdo.php
│   └── sql/
│       ├── schema.sql
│       └── seed.sql
├── controller/
│   ├── AccueilController.php
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── ChauffeurController.php
│   ├── ReservationController.php
│   ├── UserController.php
│   └── VehiculeController.php
├── model/
│   ├── ReservationModel.php
│   ├── UtilisateurModel.php
│   └── VehiculeModel.php
├── view/
│   ├── partials/
│   │   ├── header.php
│   │   └── footer.php
│   ├── accueil.php
│   ├── admin_reservations.php
│   ├── chauffeur_reservations.php
│   ├── connexion.php
│   ├── inscription.php
│   ├── reservation.php
│   ├── success.php
│   ├── user_reservations.php
│   └── vehicules.php
├── css/
├── images/
└── tests/
    └── TestRunner.php


## Rôle des principaux fichiers

- `index.php` : routeur principal. Il lit le paramètre `page` dans l'URL et appelle le contrôleur correspondant.
- `bdd/pdo.php` : connexion à la base de données avec PDO, en lisant les informations du fichier `.env`.
- `controller/` : contient la logique de traitement des pages et des formulaires.
- `model/` : contient les fonctions qui exécutent les requêtes SQL.
- `view/` : contient les fichiers d'affichage HTML/PHP.
- `schema.sql` : crée la structure de la base de données.
- `seed.sql` : ajoute des données de test.
- `tests/TestRunner.php` : exécute des tests simples sur les fonctions principales.

## Base de données

La base de données s'appelle `atc_services`.

Tables principales :

### `utilisateur`

Stocke les comptes utilisateurs.

Champs importants :

- `id_utilisateur`
- `nom`
- `prenom`
- `email`
- `mot_de_passe`
- `role`

Le champ `role` permet de différencier les clients, les administrateurs et les chauffeurs.

### `vehicule`

Stocke les véhicules disponibles.

Champs importants :

- `id_vehicule`
- `type`
- `nb_places`
- `tarif_base_km`
- `tarif_base_heure`

### `reservation`

Stocke les demandes de réservation.

Champs importants :

- `id_reservation`
- `id_utilisateur`
- `id_vehicule`
- `date_prise`
- `lieu_depart`
- `lieu_arrivee`
- `nb_passagers`
- `statut`
- `id_chauffeur`

La table `reservation` est reliée à la table `utilisateur` pour le client, à la table `vehicule` pour le véhicule choisi, et à la table `utilisateur` pour le chauffeur affecté.

## Installation en local

1. Copier le projet dans le dossier `htdocs` de XAMPP.
2. Démarrer Apache et MySQL dans XAMPP.
3. Ouvrir phpMyAdmin.
4. Importer le fichier :


bdd/sql/schema.sql

5. Importer ensuite les données de test :

bdd/sql/seed.sql

6. Créer un fichier `.env` à la racine du projet à partir de `.env.example`.

Exemple :


DB_HOST=localhost
DB_NAME=atc_services
DB_USER=root
DB_PASSWORD=


7. Ouvrir l'application dans le navigateur :


http://localhost/ATC_services_AP2-main/index.php





## Fonctionnement technique

### Exemple : création d'une réservation

1. Le client accède à `index.php?page=reservation`.
2. `index.php` charge `ReservationController.php`.
3. Si la méthode est `GET`, le contrôleur affiche le formulaire.
4. Si la méthode est `POST`, le contrôleur récupère les données envoyées.
5. Le contrôleur vérifie que l'utilisateur est connecté et qu'il a le rôle `user`.
6. Le contrôleur vérifie les champs obligatoires.
7. Le contrôleur vérifie que le véhicule existe.
8. Le contrôleur vérifie que le nombre de passagers ne dépasse pas la capacité du véhicule.
9. Le contrôleur appelle `createReservation()` dans `ReservationModel.php`.
10. Le modèle insère la réservation en base avec une requête préparée.
11. L'utilisateur est redirigé vers la page de confirmation.

## Sécurité

Le projet contient plusieurs protections :

- Les mots de passe sont hashés avec `password_hash()`.
- La connexion vérifie les mots de passe avec `password_verify()`.
- Les requêtes SQL utilisent PDO avec `prepare()` et `execute()`.
- Les données affichées dans les vues utilisent `htmlspecialchars()`.
- Les pages sensibles sont protégées par les sessions.
- Les accès sont contrôlés selon les rôles.
- Le fichier `.env` n'est pas destiné à être versionné sur GitHub.
- Le fichier `.htaccess` empêche l'affichage de certains fichiers sensibles.

## Tests

Le fichier `tests/TestRunner.php` permet de lancer des tests simples :

- vérification de la connexion PDO ;
- recherche d'un utilisateur par email ;
- récupération des véhicules ;
- récupération des réservations ;
- contrôle du hash des mots de passe ;
- contrôle des rôles autorisés.

## Limites actuelles

- Le projet ne contient pas encore de système de mot de passe oublié.
- Il n'y a pas encore de pagination pour les réservations.
- Les messages d'erreur sont affichés avec `die()`, ce qui pourrait être amélioré avec des messages utilisateur plus propres.
- La protection CSRF n'est pas encore mise en place sur les formulaires.
- Le système de notification n'est pas encore développé.

## Améliorations possibles

- Ajouter un système de mot de passe oublié.
- Ajouter une protection CSRF sur les formulaires.
- Ajouter une pagination dans les espaces admin et chauffeur.
- Ajouter un système de notification pour prévenir le client lorsqu'un chauffeur est affecté.
- Ajouter un historique des changements de statut.
- Améliorer l'interface d'administration.
- Ajouter des tests automatisés plus complets.

## Auteur

Projet réalisé par Kamelia NESSAH dans le cadre du BTS SIO SLAM.
