# SmartStage 🎯

**SmartStage** est une application web moderne de gestion et de suivi des stages PFE (Projet de Fin d'Études), conçue spécifiquement pour fluidifier la mise en relation entre les étudiants développeurs et les entreprises recruteuses.

## 🚀 Fonctionnalités Principales

### 👨‍🎓 Espace Étudiant
- **Tableau de Bord Intuitif :** Visualisation globale des statistiques (candidatures envoyées, offres acceptées).
- **Exploration des Offres :** Consultation en temps réel de toutes les offres de stage PFE publiées par les entreprises.
- **Postulation Instantanée :** Postuler à une offre en un seul clic avec système anti-doublon intégré.
- **Suivi en Temps Réel :** Interface dédiée (`mes_stages.php`) pour suivre le statut des candidatures (En attente, Accepté 🎉, Refusé).

### 🏢 Espace Entreprise / Recruteur
- **Dashboard Recruteur :** Vue d'ensemble des indicateurs clés (total des offres, candidatures reçues, dossiers en attente).
- **Gestion Complète des Offres (CRUD) :** Publication, modification et suppression des offres de stage avec spécification des technologies requises.
- **Validation des Candidats :** Interface de traitement des candidatures permettant d'accepter ou de refuser un profil instantanément.

### 🔒 Sécurité & Architecture
- **Authentification Sécurisée :** Gestion des sessions PHP et hachage des mots de passe.
- **Contrôle d'Accès par Rôles :** Redirection automatique et sécurisation des routes selon le type d'utilisateur connecté (Étudiant / Entreprise).

---

## 🛠️ Stack Technique

- **Backend :** PHP (Architecture modulaire et propre)
- **Base de données :** MySQL / MariaDB via **PDO** (Requêtes préparées contre les injections SQL)
- **Frontend :** HTML5, CSS3, **Bootstrap 5** (Layout moderne et responsive)
- **Icons :** FontAwesome 6
- **Typography :** Plus Jakarta Sans (Google Fonts)

---

## 📂 Structure du Projet

```text
smartstage/
├── app/
│   ├── controllers/
│   │   └── logout.php
│   └── models/
│       └── Offre.php
├── config/
│   └── database.php
├── views/
│   ├── entreprise/
│   │   ├── dashboard.php
│   │   ├── poster_offre.php
│   │   ├── modifier_offre.php
│   │   └── candidatures.php
│   └── etudiant/
│       ├── dashboard.php
│       └── mes_stages.php
├── index.php (Page de connexion/inscription)
└── README.md
⚙️ Installation et Configuration
1. Prérequis
Un serveur local (XAMPP, WampServer, Laragon ou MAMP)

PHP 8.0 ou supérieur

MySQL

2. Configuration de la Base de Données
Lancez votre gestionnaire MySQL (ex: phpMyAdmin).

Créez une base de données nommée smartstage.

Importez les tables (user, offres, candidatures).

Ajustez les identifiants de connexion dans le fichier config/database.php :

PHP
   $host = 'localhost';
   $db   = 'smartstage';
   $user = 'votre_utilisateur'; // Ex: root
   $pass = 'votre_mot_de_passe';
3. Déploiement
Placez le dossier du projet dans le répertoire racine de votre serveur (ex: htdocs ou www).

Ouvrez votre navigateur et accédez à http://localhost/smartstage.

📝 Licence
Ce projet est réalisé dans un but pédagogique. Vous pouvez librement le cloner, le modifier et l'adapter à vos besoins.