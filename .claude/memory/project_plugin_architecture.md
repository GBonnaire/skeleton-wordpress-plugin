---
name: plugin-architecture
description: Arborescence MVC de référence d'un plugin WordPress GBO (my_plugin_template) — rôle de chaque dossier et conventions de nommage
metadata:
  type: project
---

Tout plugin de ce projet suit la structure du template `my_plugin_template`. Ne pas créer de dossier hors de ce cadre.

## Arborescence

```
plugin/
├── mon_plugin.php              # Fichier racine : en-tête WP + constantes + bootstrap
├── autoload.php                # Chargement manuel (include_once) de tous les fichiers PHP
├── src/
│   ├── Plugin.php              # Conteneur central : registre des controllers + services
│   ├── Controller/             # Modules fonctionnels liés aux hooks WordPress
│   ├── Service/                # Logique backend SANS lien avec les hooks WordPress
│   ├── Utils/                  # Fonctions réutilisables, non rattachées à WordPress
│   ├── Dto/                    # Classes de structuration de données (remplace les tableaux)
│   ├── Model/                  # Entités en lien avec la base de données
│   ├── Command/                # Commandes WP-CLI — 1 fichier par commande
│   └── Elementor/              # Blocks / widgets Elementor
├── templates/                  # Vues — fichiers .phtml UNIQUEMENT
├── vendor/                     # Librairies externes
└── assets/
    ├── js/
    ├── css/
    └── images/
```

## Rôle de chaque couche (lecture MVC)

| Couche | Dossier | Responsabilité |
|---|---|---|
| **Controller** | `src/Controller` | Point d'entrée WordPress. C'est le SEUL endroit où l'on écrit `add_action` / `add_filter` / `add_shortcode` / `register_rest_route`. Un controller = un module fonctionnel (Settings, Ajax, Shortcode, Cron…). |
| **Service** | `src/Service` | Métier backend pur, appelable depuis n'importe quel controller. Aucun hook WordPress enregistré ici. Instancié paresseusement via le registre du `Plugin`. |
| **Model** | `src/Model` | Entités BDD (1 classe = 1 table). Lecture/écriture via `$wpdb`. Le schéma lui-même est géré par `Service/DbManager.php`. |
| **Dto** | `src/Dto` | Objets de transport de données typés. Dès qu'une donnée structurée circule entre deux couches, on crée un DTO plutôt que de passer un `array`. |
| **Utils** | `src/Utils` | Helpers statiques sans dépendance WordPress ni au `Plugin` (ex. `SanitizeKey`, `GenerateToken`). **1 fichier par domaine de fonction.** |
| **View** | `templates/` | Fichiers **`.phtml`** (jamais `.php` pour une vue). Contiennent le HTML + de l'echo, aucune logique métier. Rendus via `AbstractController::render()`. |
| **Command** | `src/Command` | Commandes WP-CLI. **1 fichier = 1 commande WP** (`wp mpt sync` → `src/Command/Sync.php`). Comme un controller, la commande ne fait qu'orchestrer : le métier vit dans un service. |
| **Elementor** | `src/Elementor` | Widgets Elementor. Leur enregistrement est déclenché depuis un controller. |

## Conventions

- **Namespace racine** : `GBO\Wordpress\Plugins\<TRIGRAMME>` (ex. `GBO\Wordpress\Plugins\MPT`).
  Le sous-namespace suit le dossier : `…\MPT\Controller`, `…\MPT\Service`, `…\MPT\Model`, `…\MPT\Dto`, `…\MPT\Utils`, `…\MPT\Command`, `…\MPT\Elementor`.
- **Dossiers au singulier** : `Controller`, `Service`, `Model`, `Dto` (pas `Controllers`/`Services`).
- **Préfixe constantes** : trigramme en majuscules — `MPT_VERSION`, `MPT_PATH`, `MPT_URL`, `MPT_FILE`, `MPT_NAME`, `MPT_BASENAME`.
- **Préfixe options/hooks** : `Plugin::PREFIX` en minuscules (ex. `mpt`), jamais en dur dans le code.
- Chaque dossier contient un `index.html` vide (protection contre le listing de répertoire) — le recréer dans tout nouveau dossier.
- Chaque fichier PHP commence par le garde `if ( ! defined( 'ABSPATH' ) ) { exit; }`.

Détails d'implémentation : [[plugin-bootstrap]], [[plugin-controller-pattern]], [[plugin-service-pattern]], [[plugin-model-dto-utils]], [[plugin-templates-phtml]], [[plugin-wp-cli-commands]].
