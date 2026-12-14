# Skeleton WordPress Plugin

> Squelette de projet pour développer un **plugin WordPress** avec une architecture MVC légère (Controller / Service / Model / Dto / Utils / Command / Elementor), un environnement **Docker** complet (WordPress, MariaDB, PhpMyAdmin, MailDev) et une intégration **Claude Code** (skills dédiés, mémoire projet, agent IA conteneurisé).

[![WordPress](https://img.shields.io/badge/WordPress-%E2%89%A56.0-21759B?logo=wordpress)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php)](https://www.php.net)
[![Docker](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker)](https://www.docker.com)

---

## Sommaire

- [Aperçu](#aperçu)
- [Stack technique](#stack-technique)
- [Installation rapide (installeurs)](#installation-rapide-installeurs)
- [Installation manuelle](#installation-manuelle)
- [Services & URLs](#services--urls)
- [Structure du projet](#structure-du-projet)
- [Architecture du plugin (MVC)](#architecture-du-plugin-mvc)
- [Commandes WP-CLI](#commandes-wp-cli)
  - [Utiliser WP-CLI](#utiliser-wp-cli)
- [Intégration Claude Code](#intégration-claude-code)
- [Commandes utiles](#commandes-utiles)

---

## Aperçu

Ce squelette fournit une base de développement complète pour créer un **plugin WordPress** propre et maintenable, conçu pour être développé avec l'aide de **Claude Code**. Il embarque :

- Un **plugin de départ** (`my_plugin_template.php`) à renommer, avec bootstrap, autoload manuel et registre de controllers/services.
- Une **architecture MVC** normalisée (Controller, Service, Model, Dto, Utils, Command, Elementor) documentée dans la mémoire du projet.
- Un **environnement Docker** complet : WordPress, MariaDB, PhpMyAdmin, MailDev, et un conteneur `claudeai` dédié au développement assisté par IA.
- Une **intégration Claude Code** : skills pour initialiser le projet, générer le README et packager le plugin en ZIP.

---

## Stack technique

| Domaine | Technologies |
|---|---|
| **Back-end** | WordPress ≥ 6.0, PHP 8.4 |
| **Base de données** | MariaDB (via `$wpdb` / `dbDelta()`) |
| **Vues** | Fichiers `.phtml` (`templates/`) |
| **Infra** | Docker Compose (WordPress, WP-CLI, MariaDB, PhpMyAdmin, MailDev, conteneur `claudeai`) |
| **CLI** | WP-CLI (service Docker `wordpress-cli`, commandes du plugin dans `src/Command/`) |
| **Outillage IA** | Claude Code (skills, mémoire projet) |

---

## Installation rapide (installeurs)

Des installeurs sont disponibles pour **Linux**, **macOS** et **Windows** dans le dépôt :

➡️ **https://github.com/GBonnaire/skeleton-installer/tree/main/wordpress-plugin**

Contrairement à l'installation manuelle, l'installeur automatise tout le démarrage : il clone le squelette, réinitialise l'historique Git (départ propre), supprime le `README.md` du squelette, déduit le **slug du plugin** du nom du répertoire de destination (minuscules, séparateurs `-`) et l'injecte à la place de `PLUGIN_NAME` dans `docker-compose.yml`, puis construit et démarre les conteneurs Docker (`docker compose up -d --build`) et attend que le conteneur `claudeai` soit prêt.

> Prérequis : **Git** et **Docker** (avec Docker Compose) installés.
>
> Le nom du répertoire de destination détermine le slug du plugin (`wp-content/plugins/<slug>`) — choisissez-le en conséquence.

### Linux / macOS

```bash
# Utiliser l'installeur (remplacer mon-plugin par le nom de votre plugin slugifié)
curl -fsSL https://raw.githubusercontent.com/GBonnaire/skeleton-installer/main/wordpress-plugin/create-project.sh | bash -s mon-plugin
```

### Windows

```bat
:: Télécharger create-project.bat depuis :
:: https://github.com/GBonnaire/skeleton-installer/tree/main/wordpress-plugin

create-project.bat mon-plugin
```

**Usage des installeurs :**

```
create-project.sh|.bat [repertoire-destination] [url-du-depot-git]
```

- `repertoire-destination` *(optionnel)* — dossier cible ; si omis, demandé de manière interactive (par défaut `.` = répertoire courant, qui doit être vide).
- `url-du-depot-git` *(optionnel)* — par défaut `https://github.com/GBonnaire/skeleton-wordpress-plugin.git`.

À la fin, l'installeur affiche les URLs des services et les prochaines étapes : terminer l'installation de WordPress sur http://localhost, activer le plugin depuis **Extensions**, puis lancer le skill Claude Code `/init-skeleton` depuis le conteneur `claudeai` (`docker compose exec claudeai bash`).

---

## Installation manuelle

Si vous préférez ne pas utiliser les installeurs :

```bash
# 1. Cloner le squelette
git clone https://github.com/GBonnaire/skeleton-wordpress-plugin.git mon-plugin
cd mon-plugin

# 2. (optionnel) repartir d'un historique Git propre
rm -rf .git && git init
```

> ⚠️ **Avant de lancer les conteneurs**, éditez `docker-compose.yml` et remplacez `PLUGIN_NAME` (dans les volumes des services `wordpress` **et** `wordpress-cli`) par le nom réel de votre plugin :
>
> ```yaml
> volumes:
>     - ./plugin:/var/www/html/wp-content/plugins/PLUGIN_NAME
> ```
>
> C'est ce nom de dossier qui déterminera le slug du plugin dans `wp-content/plugins/` — WordPress ne l'activera pas correctement si cette valeur n'est pas renseignée.

```bash
# 3. Construire et démarrer les conteneurs
docker compose up -d --build

# 4. Entrer dans l'environnement de développement (conteneur claudeai)
docker compose exec claudeai bash
```

Une fois les conteneurs démarrés, installez WordPress via l'assistant d'installation à l'adresse http://localhost, puis activez le plugin depuis **Extensions** dans l'administration.

> Avant toute génération de code, lancez le skill Claude Code `/init-skeleton` (voir [Intégration Claude Code](#intégration-claude-code)) : il renomme `my_plugin_template.php`, remplace le trigramme `GBO`/`MPT` par ceux de votre projet et prépare la mémoire.

---

## Services & URLs

Une fois les conteneurs démarrés (`docker compose up -d`) :

| Service | URL | Description |
|---|---|---|
| **WordPress** | http://localhost | Site WordPress (administration sur `/wp-admin`) |
| **PhpMyAdmin** | http://localhost:8080 | Administration MariaDB |
| **MailDev** | http://localhost:8081 | Capture & visualisation des emails |

Conteneurs Docker (`docker-compose.yml`) : `wordpress` (`wordpress:php8.4`), `db` (MariaDB), `phpmyadmin`, `maildev`, `claudeai` (environnement de développement IA), et `wordpress-cli` (`wordpress:cli-php8.4`, profil `cli` : lancé à la demande, pas par `docker compose up -d` — voir [Utiliser WP-CLI](#utiliser-wp-cli)).

> Depuis le conteneur `claudeai`, WordPress est joignable en interne via `wordpress:80` (nom du service Docker), pas `localhost`.

---

## Structure du projet

```
.
├── docker-compose.yml       # Orchestration des conteneurs (penser à définir PLUGIN_NAME)
├── docker/
│   └── claudeai/             # Dockerfile de l'environnement de développement IA (PHP 8.4, Node 24, Composer, Claude CLI, drivers navigateurs)
├── plugin/                  # Code source du plugin (monté dans wp-content/plugins/PLUGIN_NAME)
│   ├── my_plugin_template.php   # Fichier racine du plugin — à renommer
│   ├── autoload.php          # Chargement manuel (include_once) des classes du plugin
│   ├── src/
│   │   ├── Plugin.php        # Conteneur central : registre des controllers et services
│   │   ├── Controller/       # Points d'entrée WordPress (add_action / add_filter / add_shortcode…)
│   │   ├── Service/          # Logique métier backend, sans hook WordPress
│   │   ├── Command/          # Commandes WP-CLI (1 fichier par commande)
│   │   ├── Elementor/        # Widgets / blocs Elementor
│   │   └── Gutenberg/        # Blocs Gutenberg
│   ├── templates/            # Vues, fichiers .phtml uniquement
│   └── assets/                # js/ css/ images/ du plugin
├── wp/                       # Racine WordPress (montée par Docker, ignorée par Git)
└── .claude/                  # Configuration Claude Code (skills, mémoire projet)
```

---

## Architecture du plugin (MVC)

Tout plugin issu de ce squelette suit la structure de référence de `my_plugin_template` — ne pas créer de dossier hors de ce cadre.

| Couche | Dossier | Responsabilité |
|---|---|---|
| **Controller** | `src/Controller` | Point d'entrée WordPress. Seul endroit où l'on écrit `add_action` / `add_filter` / `add_shortcode` / `register_rest_route`. Un controller = un module fonctionnel (Settings, Ajax, Shortcode, Cron…). |
| **Service** | `src/Service` | Métier backend pur, appelable depuis n'importe quel controller. Aucun hook WordPress. Instancié paresseusement via le registre du `Plugin`. |
| **Model** | `src/Model` | Entités BDD (1 classe = 1 table), lecture/écriture via `$wpdb`. Le schéma est géré par `Service/DbManager.php`. |
| **Dto** | `src/Dto` | Objets de transport de données typés, à utiliser dès qu'une donnée structurée circule entre deux couches (plutôt qu'un `array`). |
| **Utils** | `src/Utils` | Helpers statiques sans dépendance WordPress ni au `Plugin` — 1 fichier par domaine de fonction. |
| **View** | `templates/` | Fichiers `.phtml` (jamais `.php`), HTML + echo uniquement, aucune logique métier. Rendus via `AbstractController::render()`. |
| **Command** | `src/Command` | Commandes WP-CLI, 1 fichier = 1 commande (`wp <prefix> sync` → `src/Command/Sync.php`). Orchestration uniquement, le métier vit dans un service. |
| **Elementor** | `src/Elementor` | Widgets Elementor, enregistrés depuis un controller. |

**Conventions :**

- Namespace racine : `GBO\Wordpress\Plugins\<TRIGRAMME>` (ex. `GBO\Wordpress\Plugins\MPT`) — sous-namespace aligné sur le dossier (`…\Controller`, `…\Service`, `…\Model`…).
- Constantes préfixées par le trigramme en majuscules : `<TRI>_VERSION`, `<TRI>_PATH`, `<TRI>_URL`, `<TRI>_FILE`, `<TRI>_NAME`, `<TRI>_BASENAME`.
- Préfixe des options/hooks : `Plugin::PREFIX` en minuscules, jamais en dur dans le code.
- Chaque dossier contient un `index.html` vide (protection contre le listing de répertoire) — à recréer dans tout nouveau dossier.
- Chaque fichier PHP démarre par le garde `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
- **Toute modification du schéma BDD dans `Service/DbManager.php` doit s'accompagner d'une montée de version du plugin** (`<TRI>_VERSION` et le docblock `Version:`) : `dbDelta()` n'est ré-exécuté que si la version change.

---

## Commandes WP-CLI

Les commandes du plugin vivent dans `src/Command/` (1 fichier = 1 commande), sont enregistrées uniquement sous garde `WP_CLI` dans `Plugin::init()`, et exposées sous le préfixe du plugin :

```bash
wp <prefix> <commande> [--options]
```

Le métier reste dans un service ; la commande se contente de lire les arguments, d'appeler le service et de formater la sortie via l'API WP-CLI (`WP_CLI::log()`, `WP_CLI::success()`, `WP_CLI::error()`…).

### Utiliser WP-CLI

WP-CLI est fourni par le service Docker `wordpress-cli` (image `wordpress:cli-php8.4`). Il partage la même base de données, la même racine WordPress (`./wp`) et le même montage du plugin que le service `wordpress`.

Ce service est déclaré dans le **profil `cli`** : il n'est pas démarré par `docker compose up -d` et s'exécute ponctuellement, une commande à la fois, via `docker compose run`. Son point d'entrée étant `wp`, on passe directement les arguments WP-CLI :

```bash
docker compose run --rm wordpress-cli <commande wp> [arguments]
```

> Les conteneurs `wordpress` et `db` doivent être démarrés (`docker compose up -d`) et WordPress installé. L'option `--rm` supprime le conteneur éphémère après exécution.

Exemples :

```bash
# Informations et aide
docker compose run --rm wordpress-cli --info
docker compose run --rm wordpress-cli help

# Installer WordPress sans passer par l'assistant web
docker compose run --rm wordpress-cli core install \
    --url=http://localhost --title="Mon site" \
    --admin_user=admin --admin_password=admin --admin_email=admin@example.com

# Gérer les extensions
docker compose run --rm wordpress-cli plugin list
docker compose run --rm wordpress-cli plugin activate <plugin-slug>

# Exécuter les commandes du plugin
docker compose run --rm wordpress-cli <prefix> <commande> [--options]
docker compose run --rm wordpress-cli help <prefix>
```

Pour éviter de retaper le préfixe Docker, un alias shell est pratique :

```bash
alias wp='docker compose run --rm wordpress-cli'
wp plugin list
```

> Le conteneur tourne avec l'utilisateur `www-data` (`33:33`), comme le serveur web : les fichiers créés par WP-CLI (extensions, uploads…) gardent donc les bons droits.

---

## Intégration Claude Code

Le squelette est conçu pour être développé avec **[Claude Code](https://claude.com/claude-code)**.

### Conteneur `claudeai`

Le service Docker `claudeai` (`docker/claudeai/Dockerfile`) fournit un environnement isolé PHP 8.4 avec Node 24, Composer, Git, Claude CLI et les drivers navigateurs (Chromium / Firefox).

```bash
docker compose exec claudeai bash   # entrer dans l'environnement IA
```

### Skills Claude Code

- **`/init-skeleton`** : à exécuter **en premier**. Recueille les informations du projet (nom, éditeur, trigramme, langues…), renomme `my_plugin_template.php`, remplace les trigrammes `GBO`/`MPT` dans les namespaces et constantes, puis initialise la mémoire du projet.
- **`/generate-readme`** : régénère un README complet et normalisé pour le plugin une fois celui-ci développé.
- **`/create-zip`** : incrémente la version (SemVer, selon l'ampleur des changements), puis package le plugin en archive ZIP prête à distribuer.

### Mémoire projet

`.claude/memory/` documente les conventions persistantes du plugin (architecture MVC, pattern Controller/Service, gestion des vues `.phtml`, commandes WP-CLI, montée de version BDD…) — à consulter via `.claude/memory/MEMORY.md` en début de session.

---

## Commandes utiles

```bash
# Docker
docker compose up -d --build      # construire et démarrer tous les conteneurs
docker compose exec claudeai bash # ouvrir un shell dans l'environnement de développement
docker compose logs -f wordpress  # suivre les logs du conteneur WordPress
docker compose down               # arrêter les conteneurs

# WP-CLI (service wordpress-cli, profil « cli », lancé à la demande)
docker compose run --rm wordpress-cli plugin list
docker compose run --rm wordpress-cli plugin activate <plugin-slug>
docker compose run --rm wordpress-cli <prefix> <commande> [--options]
```
