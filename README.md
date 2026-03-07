# UniConnect - Système de Gestion des Utilisateurs Universitaires

## Contexte du projet

Ce projet a été réalisé dans le cadre du **Projet de Fin d'Année (PFA)** de la **2ème année** à l'**ISTA CFMNTIOE** (Complexe de Formation dans Les Métiers des Nouvelles Technologies de l'Information, de l'Offshoring et de l'Électronique) **d'Oujda**, durant l'année universitaire **2023-2024**.

Le PFA incluait un **stage externe** qui s'est déroulé à la **Faculté des Sciences de l'Université Mohammed Premier d'Oujda**, sous la supervision d'un encadrant sur place. Nous avons été chargés de concevoir et développer une application web de gestion des utilisateurs adaptée au contexte universitaire.

### Equipe de développement

- **Marouan** — Développement backend (Controllers, Models, Migrations) & intégration frontend
- **Abdellah Ajebli** ([@AbdellahAjebli](https://github.com/AbdellahAjebli)) — Développement frontend (Blade templates, Dashboard) & conception de la base de données

### Encadrement

Stage externe effectué à la Faculté des Sciences, Université Mohammed Premier, Oujda, avec un encadrant de la faculté.

---

## Description

**UniConnect** est une application web de gestion universitaire développée avec **Laravel 11**. Elle permet aux administrateurs de gérer les différentes entités d'une université :

- **Etudiants** — Inscription et gestion des profils étudiants
- **Professeurs** — Gestion du corps enseignant
- **Administrateurs** — Gestion des comptes administratifs
- **Certificats** — Suivi des demandes de certificats (scolarité, réussite, etc.) avec statut de traitement
- **Cours** — Catalogue des cours disponibles
- **Portfolios** — Portfolios étudiants avec leurs projets et liens
- **Annonces d'emploi** — Publication d'offres d'emploi par filière

L'application offre une interface divisée en deux parties :
1. **Frontend public** — Page d'accueil avec présentation de la plateforme, navigation vers les formulaires de création, et carte de localisation de l'université
2. **Dashboard administratif** — Tableau de bord avec visualisation de toutes les données sous forme de tableaux

---

## Technologies utilisées

| Technologie | Version | Utilisation |
|---|---|---|
| **PHP** | 8.2+ | Langage backend |
| **Laravel** | 11.x | Framework MVC |
| **SQLite** | 3.x | Base de données (légère, sans config serveur) |
| **Bootstrap** | 5.x | Framework CSS (responsive design) |
| **Blade** | — | Moteur de templates Laravel |
| **NiceAdmin** | — | Template Bootstrap pour le dashboard |
| **AOS.js** | — | Animations au scroll |
| **Google Fonts** | — | Typographies (Roboto, Inter, Nunito) |

---

## Architecture du projet

```
gestionuser/
├── app/
│   ├── Http/Controllers/       # Contrôleurs CRUD pour chaque entité
│   │   ├── EtudiantController.php
│   │   ├── ProfesseurController.php
│   │   ├── AdministrateurController.php
│   │   ├── CertificatController.php
│   │   ├── CoursController.php
│   │   ├── PortfolioController.php
│   │   ├── AnnonceEmploiController.php
│   │   ├── ListController.php          # Contrôleur du dashboard (agrège toutes les données)
│   │   └── HomeController.php          # Page d'accueil authentifiée
│   └── Models/                 # Modèles Eloquent
│       ├── Etudiant.php        # Relations: hasMany(Certificat), hasMany(Portfolio)
│       ├── Certificat.php      # Relation: belongsTo(Etudiant)
│       ├── Portfolio.php       # Relation: belongsTo(Etudiant)
│       ├── Professeur.php
│       ├── Administrateur.php
│       ├── Cours.php
│       ├── AnnonceEmploi.php
│       └── User.php            # Modèle d'authentification Laravel
├── database/
│   ├── migrations/             # 7 migrations custom + 3 migrations Laravel par défaut
│   └── database.sqlite         # Fichier de base de données
├── resources/views/
│   ├── layouts/
│   │   ├── layout.blade.php    # Layout principal (page d'accueil, hero section)
│   │   ├── app.blade.php       # Layout pour l'authentification
│   │   └── dashboard.blade.php # Layout du tableau de bord
│   ├── auth/                   # Vues d'authentification (login, register, etc.)
│   ├── lists_index.blade.php   # Dashboard avec tous les tableaux
│   ├── *_create.blade.php      # Formulaires de création pour chaque entité
│   └── welcome.blade.php       # Page d'accueil
├── routes/
│   └── web.php                 # Définition de toutes les routes CRUD
└── public/                     # Assets statiques (CSS, JS, images)
```

---

## Modèle de données

```
┌──────────────┐       ┌──────────────┐
│  Etudiant    │       │  Certificat  │
├──────────────┤       ├──────────────┤
│ id_etudiant  │───┐   │ id_certificat│
│ nom          │   │   │ id_etudiant  │──→ FK vers Etudiant
│ prenom       │   │   │ type         │
│ email        │   │   │ date_demande │
│ motdepasse   │   │   │ statut       │
└──────────────┘   │   └──────────────┘
                   │
                   │   ┌──────────────┐
                   └──→│  Portfolio   │
                       ├──────────────┤
                       │ id_portfolio │
                       │ id_etudiant  │──→ FK vers Etudiant
                       │ titre        │
                       │ description  │
                       │ lien_project │
                       └──────────────┘

┌──────────────┐   ┌──────────────────┐   ┌──────────────┐
│ Professeur   │   │ AnnonceEmploi    │   │    Cours     │
├──────────────┤   ├──────────────────┤   ├──────────────┤
│ id_professeur│   │ id_annonce       │   │ id_cours     │
│ nom          │   │ titre            │   │ titre        │
│ prenom       │   │ description      │   │ description  │
│ email        │   │ filiere          │   └──────────────┘
│ motdepass    │   └──────────────────┘
└──────────────┘

┌──────────────────┐
│ Administrateur   │
├──────────────────┤
│ id_admin         │
│ nom              │
│ prenom           │
│ email            │
│ motdepasse       │
└──────────────────┘
```

Les relations principales :
- Un **Etudiant** peut avoir **plusieurs Certificats** (1:N)
- Un **Etudiant** peut avoir **plusieurs Portfolios** (1:N)
- La suppression d'un étudiant entraîne la suppression en cascade de ses certificats et portfolios

---

## Installation et configuration

### Prérequis

- PHP >= 8.2
- Composer
- Node.js & npm

### Etapes d'installation

```bash
# 1. Cloner le dépôt
git clone https://github.com/<votre-username>/uniconnect-gestion-universitaire.git
cd uniconnect-gestion-universitaire

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances frontend
npm install

# 4. Copier le fichier d'environnement
cp .env.example .env

# 5. Générer la clé de l'application
php artisan key:generate

# 6. Créer la base de données SQLite
touch database/database.sqlite

# 7. Exécuter les migrations
php artisan migrate

# 8. Lancer le serveur de développement
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`.

---

## Fonctionnalités

### Page d'accueil
- Hero section avec description du projet
- Navigation vers les formulaires de création
- Carte Google Maps intégrée (localisation de l'Université Mohammed Premier)
- Bouton d'accès rapide au dashboard

### Formulaires de création
Chaque entité dispose de son propre formulaire avec :
- Validation côté serveur (champs requis, format email, unicité)
- Interface responsive avec Bootstrap
- Navigation commune en header

### Dashboard (Tableau de bord)
- Affichage de toutes les entités en tableaux Bootstrap
- Organisation en grille (2 colonnes sur grand écran)
- Sidebar avec navigation
- Template NiceAdmin pour un rendu professionnel

### Authentification
- Système d'authentification complet via `laravel/ui`
- Login / Register / Mot de passe oublié
- Middleware d'authentification sur la page Home

---

## Captures d'écran

> Les captures d'écran de l'application seront ajoutées prochainement.

---

## Ce que j'ai appris

Ce projet m'a permis de consolider mes compétences sur :
- Le framework **Laravel** et le pattern **MVC**
- L'ORM **Eloquent** et les relations entre modèles
- Le système de **migrations** pour la gestion de schéma
- L'intégration de templates **Bootstrap** dans des vues **Blade**
- Le système d'**authentification** de Laravel
- La validation des données côté serveur
- Le travail en binôme et la répartition des tâches

---

## Améliorations futures possibles

- [ ] Ajouter la pagination sur les tableaux du dashboard
- [ ] Implémenter les vues d'édition et de détail pour chaque entité
- [ ] Ajouter un système de rôles (admin, professeur, étudiant)
- [ ] Upload de photos de profil pour les étudiants
- [ ] Export des données en PDF/Excel
- [ ] Recherche et filtrage dans les tableaux
- [ ] API REST pour une éventuelle application mobile

---

## Licence

Ce projet est un projet académique réalisé dans le cadre du PFA à l'ISTA NTIC Oujda.

---

*Projet de Fin d'Année — ISTA CFMNTIOE Oujda — 2023/2024*

