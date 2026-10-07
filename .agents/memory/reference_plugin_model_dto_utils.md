---
name: plugin-model-dto-utils
description: Conventions des couches src/Model (entités BDD), src/Dto (structures de données), src/Utils (helpers) et src/Elementor (widgets)
metadata:
  type: reference
---

Couches complémentaires de [[plugin-architecture]]. Ces dossiers ne sont pas présents dans le template vide `my_plugin_template` : les créer à la demande, avec un `index.html` vide dedans, et déclarer chaque fichier dans `autoload.php`.

## `src/Model` — entités base de données

1 classe = 1 table. La classe porte les colonnes en propriétés typées et les opérations CRUD via `$wpdb`. Le **schéma** (CREATE TABLE / dbDelta) reste dans `Service/DbManager.php` — voir [[plugin-service-pattern]].

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Model;

use GBO\Wordpress\Plugins\MPT\Service\DbManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Member
{
    public ?int $id = null;
    public string $email = '';
    public string $createdAt = '';

    public static function table(): string
    {
        global $wpdb;
        return $wpdb->prefix . DbManager::TABLE_NAME;
    }

    public static function find(int $id): ?self
    {
        global $wpdb;
        $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM " . self::table() . " WHERE id = %d", $id), ARRAY_A);
        return $row ? self::fromArray($row) : null;
    }

    public static function fromArray(array $row): self
    {
        $m = new self();
        $m->id        = (int) $row['id'];
        $m->email     = (string) $row['email'];
        $m->createdAt = (string) $row['created_at'];
        return $m;
    }

    public function save(): bool
    {
        global $wpdb;
        $data = ['email' => $this->email, 'created_at' => $this->createdAt];

        if ($this->id === null) {
            $ok = $wpdb->insert(self::table(), $data, ['%s', '%s']);
            $this->id = $ok ? (int) $wpdb->insert_id : null;
            return (bool) $ok;
        }
        return (bool) $wpdb->update(self::table(), $data, ['id' => $this->id], ['%s', '%s'], ['%d']);
    }
}
```

**Règle :** toute requête SQL avec variable passe par `$wpdb->prepare()`.

## `src/Dto` — structuration de données

Dès qu'une donnée structurée circule entre deux couches (controller → service, service → template), on crée un DTO plutôt que de passer un `array`. Un DTO est immuable ou en lecture seule, sans accès BDD ni WordPress.

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Dto;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SearchCriteria
{
    public function __construct(
        public readonly string $keyword = '',
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}
}
```

Différence avec un Model : le Model est persisté (il connaît sa table), le DTO n'est qu'un transporteur.

## `src/Utils` — helpers réutilisables

Fonctions utilisables à plusieurs endroits, **non rattachées à WordPress** et sans dépendance au `Plugin`. **1 fichier par domaine de fonction** (`SanitizeKey.php`, `GenerateToken.php`, `FormatDate.php`…). Méthodes `static`.

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GenerateToken
{
    public static function random(int $length = 32): string
    {
        return bin2hex(random_bytes(max(1, (int) ceil($length / 2))));
    }
}
```

Usage : `\GBO\Wordpress\Plugins\MPT\Utils\GenerateToken::random(64);`

Si le helper a besoin du contexte du plugin ou d'options WordPress, ce n'est pas un Util → c'est un Service.

## `src/Elementor` — widgets

Une classe par widget, étendant `\Elementor\Widget_Base`. Son enregistrement est déclenché depuis un **controller** (couche hooks), jamais depuis le fichier du widget.

```php
// dans src/Controller/ElementorWidgets.php
public function init(): void
{
    add_action('elementor/widgets/register', [$this, 'registerWidgets']);
}

public function registerWidgets($widgets_manager): void
{
    $widgets_manager->register(new \GBO\Wordpress\Plugins\MPT\Elementor\MyWidget());
}
```

Le `render()` du widget délègue l'affichage à un template `.phtml` — voir [[plugin-templates-phtml]].

## `src/Gutenberg` — Block natif à wordpress

Une classe par block