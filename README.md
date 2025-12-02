# NomDuPlugin

Une ossature de plugin WordPress orientée objet (POO) avec autoload PSR‑4.  
Ce plugin sert de base pour développer des extensions structurées et modulaires.

---

## Description

Ce plugin fournit une architecture de départ pour créer un plugin WordPress moderne en utilisant :  

- **PHP Orienté Objet (POO)**
- **Autoload PSR‑4** via Composer
- **Bonne séparation des responsabilités** (classes pour le plugin, pages admin, hooks, etc.)
- **Compatible avec les standards WordPress** pour l’activation, la désactivation et la désinstallation.

---

## Installation

1. Clonez le dépôt dans le dossier `wp-content/plugins/` de votre site WordPress :
   ```bash
   git clone https://github.com/votre-utilisateur/nomduplugin.git
2. cd nomduplugin
   composer install


## Struture
nomduplugin/
│
├─ inc/                # Dossier principal pour toutes les classes (autoload PSR‑4)
│  ├─ Main.php         # Classe principale du plugin
│  ├─ Admin/           # Classes pour l'administration
│  ├─ Front/           # Classes pour le front-end
│  └─ Utils/           # Classes utilitaires
│
├─ vendor/             # Dépendances Composer (à ne pas pousser sur GitHub)
├─ composer.json       # Définition des dépendances et autoload PSR‑4
├─ composer.lock
└─ nomduplugin.php     # Fichier principal du plugin (bootstrap)
