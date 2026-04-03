# 🚗 RentPark - Écosystème de Gestion de Location de Véhicules

![Docker](https://img.shields.io/badge/docker-%230db7ed.svg?style=for-the-badge&logo=docker&logoColor=white)
![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![Kotlin](https://img.shields.io/badge/kotlin-%237F52FF.svg?style=for-the-badge&logo=kotlin&logoColor=white)
![Blazor](https://img.shields.io/badge/blazor-%235C2D91.svg?style=for-the-badge&logo=blazor&logoColor=white)
![Python](https://img.shields.io/badge/python-3670A0?style=for-the-badge&logo=python&logoColor=ffdd54)

**RentPark** est un système d'information complet conçu pour la gestion d'une agence de location de véhicules. Ce projet a été réalisé dans le cadre d'une SAE (Situation d'Apprentissage et d'Évaluation) de deuxième année de BUT Informatique.

Il propose une architecture distribuée moderne incluant une API en microservices, un site web client, une application mobile native, un panel d'administration et un bot Discord.

---

## 🌟 Fonctionnalités

- **📱 Application Mobile (Android / Kotlin)** : Interface dédiée aux clients pour gérer leur compte, consulter la flotte de véhicules, et suivre leurs contrats de location.
- **💻 Site Web (PHP / Twig)** : Vitrine web pour l'agence permettant la réservation et la consultation des véhicules pour les clients.
- **⚙️ Panel Administrateur (Blazor / C#)** : Tableau de bord complet pour les employés et administrateurs (gestion des clients, de la flotte, validation des contrats, statistiques).
- **🔌 API Microservices (PHP / Slim Framework)** : Architecture back-end découpée en services indépendants (Auth, Clients, Vehicule, Contrat, Planning, Stats, Rappell, Utilisateurs) sécurisée par JWT.
- **🤖 Bot Discord (Python)** : Bot utilitaire pour le système de rappels et les notifications de l'agence.

---

## 🛠️ Technologies Utilisées

- **Back-end API** : PHP 8, [Slim Framework](https://www.slimframework.com/), JWT pour l'authentification.
- **Base de données** : MySQL / MariaDB.
- **Front-end Web** : PHP, HTML/CSS, Twig.
- **Front-end Admin** : C#, ASP.NET Core Blazor.
- **Mobile** : Kotlin, Jetpack Compose / XML (Android Studio).
- **Bot Discord** : Python (`discord.py`).
- **Infrastructure & Déploiement** : Docker, Docker Compose, GitLab CI/CD.
- **Conception** : Draw.io (MCD/MLD), PlantUML (Diagrammes de classes), MS Project (Gantt).

---

## 📁 Structure du Projet

Le dépôt est organisé de la manière suivante :

```text
├── api/                             # Architecture Microservices (PHP/Slim)
│   ├── Auth/                        # Service d'authentification (JWT)
│   ├── Clients/                     # Service de gestion des clients
│   ├── Contrat/                     # Service de gestion des contrats de location
│   ├── Planning/                    # Service de gestion des plannings
│   ├── Rappell/                     # Service de gestion des rappels
│   ├── Stats/                       # Service de génération des statistiques
│   ├── Utilisateurs/                # Service de gestion des utilisateurs (employés)
│   ├── Vehicule/                    # Service de gestion de la flotte
│   └── Docker-compose.yml           # Orchestration des conteneurs API + DB
├── sae_2a_rentpark/
│   ├── Analyse/                     # Maquettes, Storyboards, Cas d'utilisation et assets UI
│   ├── BaseDeDonnees/               # Scripts SQL (rentpark.sql) et modèles (MCD/MLD)
│   ├── Blazor/BlazorAdminRentPark/  # Code source du panel administrateur (C#)
│   ├── BotDiscord/                  # Code source du bot Discord (Python)
│   ├── Conception/                  # Diagrammes de classes (PlantUML)
│   ├── GestionDeProjet/             # Diagrammes de Gantt et planification (.mpp)
│   ├── RentParkKotlin/              # Code source de l'application Android
│   └── siteSAE2A/                   # Code source du site web vitrine (PHP)
└── README.md
```
