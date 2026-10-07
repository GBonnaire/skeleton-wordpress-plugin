---
name: plugin-bootstrap
description: Squelette du fichier racine du plugin, de autoload.php et de src/Plugin.php (registre controllers + services)
metadata:
  type: reference
---

Amorçage d'un plugin suivant [[plugin-architecture]]. Exemple avec le trigramme `MPT` (`my_plugin_template`).

## 1. Fichier racine `mon_plugin.php`

En-tête WordPress, constantes, include de `autoload.php`, puis instanciation de `Plugin` sur `plugins_loaded`.

```php
<?php
/**
 * Plugin Template
 *
 * @package   my_plugin_template
 * @copyright Copyright (C) 2025, BPX
 *
 * @wordpress-plugin
 * Plugin Name: Plugin Template
 * Version:     1.0.0
 * Description: Template de plugin GBonnaire
 * Author:      GBonnaire
 * Author URI:  https://www.gbonnaire.fr
 * Text Domain: my-plugin-template
 * Requires at least: 6.0
 * Requires PHP: 8.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! function_exists( 'add_filter' ) ) {
    header( 'Status: 403 Forbidden' );
    header( 'HTTP/1.1 403 Forbidden' );
    exit();
}

// Plugin constants
define( 'MPT_VERSION', '1.0.0' );
if (!defined('MPT_NAME'))     { define( 'MPT_NAME', 'My Plugin Template' ); }
define( 'MPT_FILE', __FILE__ );
if (!defined('MPT_BASENAME')) { define( 'MPT_BASENAME', dirname(plugin_basename(__FILE__)) ); }
define( 'MPT_PATH', plugin_dir_path( MPT_FILE ) );
define( 'MPT_URL',  plugin_dir_url( MPT_FILE ) );

include __DIR__ . '/autoload.php';

function MPT_load() {
    new \GBO\Wordpress\Plugins\MPT\Plugin();
}
add_action( 'plugins_loaded', 'MPT_load' );
```

Le fichier racine embarque aussi le helper de debug `bpx_dd($var, $die = true)` (dump coloré + `die`), défini sous garde `function_exists`.

**`MPT_VERSION` doit être synchronisé avec le `Version:` du docblock** — voir [[db-schema-version-bump]].

## 2. `autoload.php`

Pas de Composer : chargement manuel par `include_once`, **dans l'ordre des dépendances** (classes abstraites avant leurs enfants).

```php
<?php
// Load plugin core files
include_once __DIR__ . "/src/Plugin.php";

include_once __DIR__ . "/src/Controller/AbstractController.php";
include_once __DIR__ . "/src/Controller/Settings.php";

include_once __DIR__ . "/src/Service/AbstractService.php";
include_once __DIR__ . "/src/Service/DbManager.php";

include_once __DIR__ . "/src/Command/Sync.php";

include_once __DIR__ . "/src/Utils/SanitizeKey.php";
include_once __DIR__ . "/src/Dto/MyDto.php";
include_once __DIR__ . "/src/Model/MyEntity.php";
```

Toute nouvelle classe doit être ajoutée ici, sinon elle n'est jamais chargée.

Pour une librairie dans `vendor/`, ajouter un autoloader PSR-4 dédié :

```php
$vendorDir = __DIR__ . '/vendor/VENDORNAME';
if (is_dir($vendorDir)) {
    spl_autoload_register(function ($class) use ($vendorDir) {
        if (strpos($class, 'VendorNamespace\\') !== 0) { return; }
        $relative = str_replace('VendorNamespace\\', '', $class);
        $path = $vendorDir . '/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($path)) { include_once $path; }
    });
}
```

## 3. `src/Plugin.php`

Classe centrale : constantes globales, instanciation **immédiate** des controllers, enregistrement **paresseux** des services, mise à jour BDD.

```php
<?php

namespace GBO\Wordpress\Plugins\MPT;

use GBO\Wordpress\Plugins\MPT\Service\AbstractService;
use GBO\Wordpress\Plugins\MPT\Service\DbManager;
use GBO\Wordpress\Plugins\MPT\Controller\Settings as ControllerSettings;

class Plugin
{
    const EDITOR_NAME = "Societe X";
    const PREFIX      = "mpt";

    private array $controllers = [];

    /** @var array<string, AbstractService|class-string<AbstractService>> */
    private array $services = array();

    public function __construct()
    {
        $this->init();

        $db = $this->getDbManager();
        $db->update(MPT_VERSION);
    }

    private function init(): void
    {
        // Controllers : instanciés tout de suite, ils posent leurs hooks dans init()
        $this->controllers['settings'] = new ControllerSettings($this);

        // Services : enregistrés par nom, instanciés au premier accès
        $this->registerService("db", DbManager::class);

        // Commandes WP-CLI : uniquement en contexte CLI (voir [[plugin-wp-cli-commands]])
        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command(self::PREFIX . ' sync', new \GBO\Wordpress\Plugins\MPT\Command\Sync($this));
        }
    }

    public function getDbManager(): DbManager
    {
        return $this->getService("db");
    }

    /** Enregistre un service. L'instanciation est paresseuse. */
    public function registerService(string $serviceName, $className)
    {
        $this->services[strtoupper($serviceName)] = $className;
    }

    /** Récupère un service par son nom (insensible à la casse), ou NULL. */
    public function getService(string $serviceName)
    {
        if (array_key_exists(strtoupper($serviceName), $this->services)) {
            if (is_string($this->services[strtoupper($serviceName)])) {
                $this->services[strtoupper($serviceName)] = new $this->services[strtoupper($serviceName)]($this);
            }
            return $this->services[strtoupper($serviceName)];
        } else {
            return NULL;
        }
    }
}
```

**Règles :**
- Chaque service enregistré a son getter typé dédié (`getDbManager()`, `getMyService()`…) — c'est l'accès recommandé, `getService()` restant le mécanisme bas niveau.
- L'enqueue global des assets se fait via une méthode publique de `Plugin` accrochée dans `init()` (ex. `add_action('wp_enqueue_scripts', [$this, 'enqueueAssets'])`), avec `MPT_URL` pour les chemins et `MPT_VERSION` en cache-buster.