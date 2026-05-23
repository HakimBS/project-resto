# 🫕 Tabouna Express — Symfony MVC

Plateforme de livraison de cuisine tunisienne authentique.
**Stack :** PHP 8.1+ · Symfony 6.4 · Doctrine ORM · Twig · Bootstrap 5 · SQLite

---

## ⚡ Installation rapide (5 étapes)

### Prérequis
```
PHP >= 8.1     (avec extensions : pdo_sqlite, intl, ctype, iconv)
Composer >= 2
```

---

### Étape 1 — Cloner / extraire le projet
```bash
cd /var/www    # ou tout dossier de votre choix
unzip tabouna-express.zip
cd tabouna
```

---

### Étape 2 — Installer les dépendances PHP
```bash
composer install
```
> ⏳ Télécharge Symfony, Doctrine, Twig... (~2 minutes)

---

### Étape 3 — Configurer l'environnement
Le fichier `.env` est pré-configuré avec SQLite (aucune DB externe nécessaire) :
```dotenv
APP_ENV=dev
APP_SECRET=tabouna_secret_change_in_production_32chars
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```
Pour utiliser **MySQL** en production, modifier :
```dotenv
DATABASE_URL="mysql://user:password@127.0.0.1:3306/tabouna?serverVersion=8.0"
```

---

### Étape 4 — Créer la base de données et les tables
```bash
# Créer la BDD (SQLite : crée le fichier var/data.db)
php bin/console doctrine:database:create

# Exécuter la migration (crée les tables)
php bin/console doctrine:migrations:migrate --no-interaction

# Charger les données de démo (12 plats + 2 utilisateurs)
php bin/console doctrine:fixtures:load --no-interaction
```

---

### Étape 5 — Lancer le serveur de développement
```bash
php -S localhost:8000 -t public/
# OU avec le Symfony CLI :
symfony server:start
```

🌐 Ouvrir : **http://localhost:8000**

---

## 👤 Comptes de démo

| Rôle   | Email                | Mot de passe |
|--------|----------------------|--------------|
| Admin  | admin@tabouna.tn     | Admin@1234   |
| Client | ahmed@example.com    | Ahmed@1234   |

---

## 🗺️ URLs principales

| URL                      | Description                  | Accès      |
|--------------------------|------------------------------|------------|
| `/`                      | Page d'accueil               | Public     |
| `/menu`                  | Catalogue complet            | Public     |
| `/menu/search?q=couscous`| Recherche de plats           | Public     |
| `/login`                 | Connexion                    | Public     |
| `/register`              | Inscription                  | Public     |
| `/panier`                | Panier (session)             | Public     |
| `/commande/valider`      | Checkout                     | 🔐 User    |
| `/profil`                | Mon profil                   | 🔐 User    |
| `/commande/mes-commandes`| Historique                   | 🔐 User    |
| `/admin`                 | Dashboard admin              | 🔐 Admin   |
| `/admin/commandes`       | Gestion commandes            | 🔐 Admin   |

---

## 🏗️ Architecture MVC

```
tabouna/
├── src/
│   ├── Controller/         ← Contrôleurs (logique HTTP)
│   │   ├── HomeController.php
│   │   ├── MenuController.php
│   │   ├── SecurityController.php
│   │   ├── CartController.php
│   │   ├── OrderController.php
│   │   ├── ProfileController.php
│   │   └── AdminController.php
│   ├── Entity/             ← Modèles Doctrine (BDD)
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Dish.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   ├── Repository/         ← Requêtes SQL métier
│   ├── Form/               ← Formulaires Symfony
│   └── DataFixtures/       ← Données de démo
├── templates/              ← Vues Twig (héritage base.html.twig)
│   ├── base.html.twig
│   ├── home/
│   ├── menu/
│   ├── auth/
│   ├── order/
│   └── admin/
├── migrations/             ← Schéma BDD versionné
├── config/                 ← YAML de configuration
└── public/                 ← Point d'entrée web
    ├── index.php
    └── css/tabouna.css
```

---

## 🔧 Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Voir toutes les routes
php bin/console debug:router

# Voir la config sécurité
php bin/console debug:firewall

# Générer une migration après modif d'entité
php bin/console make:migration

# Créer un nouvel admin
php bin/console app:create-user  # (si commande créée)
```

---

## 🔐 Sécurité implémentée

- **CSRF** : tokens sur tous les formulaires
- **Hashage** : bcrypt/argon2 via `UserPasswordHasherInterface`
- **Contrôle d'accès** : `access_control` YAML + `#[IsGranted]`
- **Sessions** : panier stocké côté serveur (pas localStorage)
- **Validation** : contraintes Symfony sur toutes les entrées
- **XSS** : échappement automatique Twig (`{{ }}`)
- **Injection SQL** : requêtes paramétrées Doctrine (DQL)
