# Médiathèque IPNET - Catalogue dynamique (TP1 PHP)

Projet réalisé dans le cadre de l'UE **IT 231 - Développement Web I** (Licence, Semestre 3, année 2026-2027).

## Description

Mini-site PHP permettant d'afficher le catalogue de livres de la médiathèque IPNET.
Aucune base de données n'est utilisée : les livres sont stockés dans un tableau associatif PHP
(`data/livres.php`). Le projet utilise `include` / `require` pour factoriser l'en-tête, le pied
de page et les fonctions, et `htmlspecialchars()` pour sécuriser les données affichées.

## Prérequis

- PHP 8.0 ou plus récent
- Un serveur local : XAMPP, WAMP, MAMP ou le serveur intégré de PHP
- Un navigateur web

## Installation et lancement

### Avec XAMPP

1. Copier le dossier `mediatheque-mp1` dans `C:\xampp\htdocs\`.
2. Démarrer **Apache** depuis le panneau de contrôle XAMPP.
3. Ouvrir `http://localhost/mediatheque-mp1/` dans le navigateur
   (ajouter le port si Apache n'utilise pas le port 80, par exemple `http://localhost:8080/mediatheque-mp1/`).

### Avec le serveur intégré de PHP

```bash
cd mediatheque-mp1
php -S localhost:8000
```

Puis ouvrir `http://localhost:8000/`.

## Structure du projet

```
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── fonctions.php
├── data/
│   └── livres.php
├── css/
│   └── style.css
└── README.md
```

## Fonctionnalités réalisées

- **Accueil** (`index.php`) : message de bienvenue, lien vers le catalogue, nombre total de livres
  et nombre de livres disponibles (calculés en PHP).
- **Catalogue** (`catalogue.php`) : affichage de tous les livres sous forme de cartes
  (titre, auteur, année, catégorie, prix, disponibilité) et nombre de livres affichés.
- **Filtrage par catégorie** : `catalogue.php?categorie=roman`. Le paramètre est validé ;
  un message s'affiche si la catégorie n'existe pas, avec un lien pour revenir à l'affichage complet.
- **Détail d'un livre** (`detail.php?id=3`) : informations complètes, vérification de l'existence
  de l'identifiant et message d'erreur propre si l'identifiant est absent ou invalide.
- **À propos** (`apropos.php`) : présentation de la médiathèque et date du jour (fonction PHP).
- **Fonctions** (`includes/fonctions.php`) : `afficherLivre`, `filtrerParCategorie`,
  `trouverLivreParId`, `compterLivresDisponibles` (et quelques fonctions utilitaires).
- **Sécurité de base** : `htmlspecialchars()` sur toutes les données affichées, validation des
  paramètres GET (`filter_input` pour l'identifiant, liste blanche pour la catégorie).

## Auteur

AMOU Hugues - GENIE LOGICIEL - IPNET Institute of Technology
