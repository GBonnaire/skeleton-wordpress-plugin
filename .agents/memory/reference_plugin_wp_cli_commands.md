---
name: plugin-wp-cli-commands
description: Pattern des commandes WP-CLI (src/Command) — 1 fichier par commande wp, enregistrement conditionnel et délégation au service
metadata:
  type: reference
---

Couche Command de [[plugin-architecture]] : point d'entrée en ligne de commande, pendant CLI du controller.

## Règle : 1 fichier = 1 commande WP

`src/Command/Sync.php` → `wp mpt sync`. Une commande qui a plusieurs actions les expose en **sous-commandes** (méthodes publiques `__invoke`, `run`, `reset`…), mais reste dans un seul fichier.

Nommage : la classe porte le nom de la commande en PascalCase, sans suffixe `Command`.

## Squelette

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Command;

use GBO\Wordpress\Plugins\MPT\Plugin;
use WP_CLI;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Sync
{
    protected Plugin $plugin;

    public function __construct(Plugin $plugin)
    {
        $this->plugin = $plugin;
    }

    /**
     * Synchronise les données distantes.
     *
     * ## OPTIONS
     *
     * [--force]
     * : Force la resynchronisation complète.
     *
     * [--dry-run]
     * : Simule sans écrire en base.
     *
     * ## EXAMPLES
     *
     *     wp mpt sync --force
     *
     * @param array $args Arguments positionnels.
     * @param array $assocArgs Options nommées.
     * @return void
     */
    public function __invoke(array $args, array $assocArgs): void
    {
        $force  = (bool) ($assocArgs['force'] ?? false);
        $dryRun = (bool) ($assocArgs['dry-run'] ?? false);

        // Le métier est délégué au service, jamais écrit ici
        $result = $this->plugin->getMyService()->sync($force, $dryRun);

        if ($result === false) {
            WP_CLI::error('Synchronisation échouée.');   // error() interrompt avec un code de sortie ≠ 0
        }

        WP_CLI::success(sprintf('%d éléments synchronisés.', $result));
    }
}
```

Le **docblock est l'interface** : WP-CLI le parse pour générer `wp help mpt sync` et pour valider les options. Les sections `## OPTIONS` / `## EXAMPLES` ne sont pas décoratives.

## Enregistrement

Toujours conditionné à `WP_CLI` — le fichier ne doit rien exécuter en contexte web.

Dans `Plugin::init()` :

```php
if (defined('WP_CLI') && WP_CLI) {
    \WP_CLI::add_command(self::PREFIX . ' sync', new \GBO\Wordpress\Plugins\MPT\Command\Sync($this));
}
```

Et dans `autoload.php` (voir [[plugin-bootstrap]]) :

```php
include_once __DIR__ . "/src/Command/Sync.php";
```

Le namespace de commande est toujours `Plugin::PREFIX` (`wp mpt <commande>`), pour éviter les collisions avec les commandes natives et les autres plugins.

## Règles

- **Aucune logique métier dans la commande** : elle lit les arguments, appelle un service ([[plugin-service-pattern]]), formate la sortie. Même contrat qu'un controller.
- Sortie via l'API WP-CLI, jamais `echo` : `WP_CLI::log()`, `WP_CLI::success()`, `WP_CLI::warning()`, `WP_CLI::error()` (qui interrompt), `WP_CLI\Utils\format_items()` pour les tableaux, `WP_CLI\Utils\make_progress_bar()` pour les traitements longs.
- Pas de `nonce` ni de `current_user_can()` en CLI (pas de session) : si la commande touche à des données sensibles, le documenter dans le docblock.
- Pour les traitements de masse, itérer par lots et appeler `WP_CLI\Utils\wp_clear_object_cache()` entre les lots pour éviter la saturation mémoire.