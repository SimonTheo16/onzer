# Onzer — Catalogue musical & lecteur audio

Application web développée en **PHP** et **PostgreSQL** selon une architecture **MVC**, permettant de parcourir un catalogue d'albums et d'artistes, d'écouter des pistes, de gérer le catalogue (ajout, modification, suppression) et d'authentifier les utilisateurs via des sessions sécurisées.

---

## Fonctionnalités

- **Catalogue musical** : affichage des artistes et des albums avec recherche par titre ou artiste.
- **Lecteur audio** : lecture des pistes d'un album depuis la vue dédiée (`play_track.php`).
- **Gestion du catalogue (CRUD)** :
  - Ajout d'un artiste avec avatar.
  - Ajout, modification et suppression d'un album avec validation des champs, gestion des pistes (JSON) et téléversement de pochette.
- **Authentification et sessions** :
  - Inscription avec validation stricte côté serveur et hachage des mots de passe (`password_hash` / `PASSWORD_DEFAULT`).
  - Connexion (`password_verify`) et déconnexion (`session_destroy`).
  - Gestion des rôles (`is_admin`) et protection des actions d'administration (`requireAdmin()`).

---

## Stack technique

- **Back-end** : PHP 8+ (PDO, requêtes préparées, architecture orientée objet)
- **Base de données** : PostgreSQL
- **Front-end** : HTML5, CSS3, Bootstrap 5, Font Awesome
- **Architecture** : MVC légère (`entities/`, `repositories/`, `views/`, `core/`)

---

## Structure du projet

```text
onzer/
├── core/
│   ├── functions.php        # Helpers de rendu (render), redirection (redirect) et session (currentUser, requireAdmin)
│   ├── Repository.php       # Classe mère gérant la connexion PDO à PostgreSQL
│   ├── upload.php           # Validation et enregistrement des images (pochettes, avatars)
│   └── validation.php       # Validation des formulaires d'albums et hydratation
├── entities/
│   ├── Album.php            # Entité Album
│   ├── Artist.php           # Entité Artist
│   └── User.php             # Entité User
├── repositories/
│   ├── AlbumRepository.php  # Accès aux données de la table album
│   ├── ArtistRepository.php # Accès aux données de la table artist
│   └── UserRepository.php   # Accès aux données de la table users
├── views/
│   ├── header.php           # En-tête et navigation
│   ├── footer.php           # Pied de page
│   ├── player_footer.php    # Barre de lecture audio
│   ├── view_album_form.php  # Formulaire création / modification d'album
│   ├── view_create_artist.php
│   ├── view_create_user.php
│   ├── view_list_albums.php # Catalogue principal
│   ├── view_login.php       # Formulaire de connexion
│   └── view_play_track.php  # Lecteur d'album et liste des pistes
├── config.php               # Paramètres de connexion PostgreSQL (à configurer)
├── schema.sql               # Script de création et d'initialisation des tables
├── index.php                # Point d'entrée
├── list_albums.php          # Contrôleur du catalogue
├── play_track.php           # Contrôleur du lecteur audio
├── create_album.php         # Contrôleur d'ajout d'album
├── update_album.php         # Contrôleur de modification d'album
├── delete_album.php         # Contrôleur de suppression d'album
├── create_artist.php        # Contrôleur d'ajout d'artiste
├── create_user.php          # Contrôleur d'inscription
├── login.php                # Contrôleur de connexion
└── logout.php               # Contrôleur de déconnexion
```

---

## Installation

### 1. Cloner le dépôt

```bash
git clone [https://github.com/](https://github.com/)<ton-utilisateur>/onzer.git
cd onzer
```

### 2. Configurer la base de données

Renseigne tes identifiants PostgreSQL dans `config.php` :

```php
<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'onzer');
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');
define('DB_CHARSET', 'utf8');
```

### 3. Initialiser les tables et les données de test

```bash
psql -h localhost -U votre_utilisateur -d onzer -f schema.sql
```

### 4. Comptes de démonstration

| Rôle | Email | Mot de passe |
| :--- | :--- | :--- |
| Administrateur | `admin@onzer.local` | `Admin123!` |
| Utilisateur | `user@onzer.local` | `User123!` |
