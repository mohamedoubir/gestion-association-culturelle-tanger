
# Gestion d'une Association Culturelle – Tanger

## Description

Application web de gestion d'une association culturelle réalisée dans le cadre d'un projet de formation.

Ce projet permet de faciliter la gestion des activités, des événements et des inscriptions des participants au sein d'une association culturelle.

## Technologies utilisées

- PHP natif
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- Architecture MVC

## Fonctionnalités

- Authentification de l'administrateur.
- Gestion des catégories.
- Gestion des événements.
- Gestion des participants.
- Gestion des inscriptions.
- Opérations CRUD (Create, Read, Update, Delete).
- Vérification de la disponibilité des places.
- Prévention des inscriptions en double.
- Déconnexion de l'administrateur.

## Architecture du projet

```text
gestion-association-culturelle-tanger/
│
├── assets/
│
├── config/
│
├── controllers/
│
├── models/
│
├── views/
│
├── index.php
│
├── setup_admin.php
│
└── README.md
```

## Installation

1. Cloner le repository :

```bash
git clone https://github.com/mohamedoubir/gestion-association-culturelle-tanger.git
```

2. Placer le projet dans le dossier `htdocs` de XAMPP.

3. Démarrer Apache et MySQL.

4. Créer une base de données dans phpMyAdmin avec le nom configuré dans le projet.

5. Importer le fichier SQL de la base de données, après l'avoir ajouté au repository.

6. Configurer les informations de connexion à la base de données dans le dossier `config/`.

7. Ouvrir le projet dans le navigateur :

```text
http://localhost/gestion-association-culturelle-tanger/
```

## Structure MVC

- **Models :** Gestion des données et interactions avec la base de données.
- **Views :** Interfaces utilisateur.
- **Controllers :** Gestion des requêtes et de la logique applicative.
- **Config :** Configuration de la connexion à la base de données.

## Auteur

**Mohamed Oubir**

GitHub: https://github.com/mohamedoubir

## Type de projet

Projet académique – Développement Digital.
