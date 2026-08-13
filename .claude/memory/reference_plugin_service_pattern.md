---
name: plugin-service-pattern
description: Pattern des services (src/Service) — AbstractService, enregistrement paresseux dans Plugin, et DbManager pour le schéma BDD
metadata:
  type: reference
---

Couche Service de [[plugin-architecture]] : logique backend réutilisable, **sans aucun `add_action`/`add_filter`**. Un service ne s'exécute que parce qu'un controller l'appelle.

## `src/Service/AbstractService.php`

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Service;

use GBO\Wordpress\Plugins\MPT\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

abstract class AbstractService {
    protected Plugin $plugin;

    public function __construct(Plugin $plugin)
    {
        $this->plugin = $plugin;
        $this->init();
    }

    public function init(): void
    {

    }

    protected function getPlugin(): Plugin
    {
        return $this->plugin;
    }
}
```

Structure identique à `AbstractController` — la différence est sémantique et se voit dans `init()` : un service y prépare son état (lecture d'options, config), il n'y branche pas de hooks.

## Squelette d'un nouveau service (`MyService.php`)

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Service;

use GBO\Wordpress\Plugins\MPT\Controller\Settings;

class MyService extends AbstractService
{
    private string $fieldA = '';

    public function init(): void
    {
        // Exemple : récupération d'une option définie par le controller Settings
        $this->fieldA = (string) get_option($this->plugin::PREFIX . Settings::FIELD_A, '');
    }

    public function doSomething(): bool
    {
        // métier…
        return true;
    }
}
```

## Câblage en 3 étapes

1. `autoload.php` : `include_once __DIR__ . "/src/Service/MyService.php";` (après `AbstractService.php`)
2. `Plugin::init()` : `$this->registerService("my-service", MyService::class);`
3. `Plugin` : ajouter le getter typé
   ```php
   public function getMyService(): ?MyService
   {
       return $this->getService('my-service');
   }
   ```

Appel depuis un controller : `$this->getPlugin()->getMyService()->doSomething();`

Les services sont instanciés **au premier `getService()`**, pas au chargement du plugin. Un service jamais appelé n'est jamais construit.

## `src/Service/DbManager.php` — service particulier

Service systématiquement présent : il gère le **schéma** de la base (les entités, elles, vivent dans `src/Model` — voir [[plugin-model-dto-utils]]). Il est appelé dès le constructeur de `Plugin` via `$this->getDbManager()->update(MPT_VERSION);`.

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Service;

use GBO\Wordpress\Plugins\MPT\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DbManager extends AbstractService
{
    const TABLE_NAME = 'here_table_name';

    /** Met à jour la BDD si nécessaire */
    public function update(string $version) {
        $currentVersion = get_option($this->plugin::PREFIX . '_version');

        if (version_compare($currentVersion, $version, '<')) {
            $this->executeUpdate($version);
            update_option($this->plugin::PREFIX . '_version', $version);
        }
    }

    /** Exécute les requêtes SQL de migration */
    private function executeUpdate(string $version) {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        if (version_compare($version, '1.0.0', '>=')) {
            $table_name = $wpdb->prefix . self::TABLE_NAME;
            $sql = "CREATE TABLE $table_name ( ... ) {$charset_collate};";
            dbDelta($sql);
        }
    }
}
```

**Fonctionnement des migrations :** un bloc `if (version_compare($version, 'X.Y.Z', '>='))` par palier de schéma, cumulatifs. `dbDelta()` compare le `CREATE TABLE` à l'existant et applique le delta.

⚠️ Une modification de `DbManager.php` sans montée de version ne s'applique jamais sur un site déjà installé — voir [[db-schema-version-bump]].