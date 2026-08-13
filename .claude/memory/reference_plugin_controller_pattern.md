---
name: plugin-controller-pattern
description: Pattern des controllers (src/Controller) — AbstractController, hooks WordPress, et exemple complet du controller Settings
metadata:
  type: reference
---

Couche Controller de [[plugin-architecture]] : seul endroit du plugin où l'on branche des hooks WordPress.

## `src/Controller/AbstractController.php`

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Controller;

use GBO\Wordpress\Plugins\MPT\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

abstract class AbstractController {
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

    /**
     * Rend un template du dossier templates/ et retourne le HTML produit.
     *
     * @param string $pathTemplate Nom du template sans extension (ex. 'page_example' ou 'admin/settings').
     * @param array<string, mixed> $var Variables exposées au template.
     * @return string
     * @throws Exception Si le template est introuvable ou hors du dossier templates/.
     */
    protected function render(string $pathTemplate, array $var = []): string
    {
        $templatesDir = MPT_PATH . 'templates/';
        $templateFile = $templatesDir . ltrim($pathTemplate, '/') . '.phtml';

        // Empêche toute sortie du dossier templates/ via '../'
        $realFile = realpath($templateFile);
        $realDir  = realpath($templatesDir);

        if ($realFile === false || $realDir === false || strpos($realFile, $realDir . DIRECTORY_SEPARATOR) !== 0) {
            error_log('[' . MPT_NAME . '] Template introuvable : ' . $templateFile);
            throw new Exception('No file template found : ' . esc_html($pathTemplate));
        }

        $plugin = $this->getPlugin();
        extract($var, EXTR_SKIP);

        ob_start();
        include $realFile;
        return (string) ob_get_clean();
    }

    /**
     * Rend un template et l'affiche directement (pages admin, hooks d'affichage).
     */
    protected function display(string $pathTemplate, array $var = []): void
    {
        echo $this->render($pathTemplate, $var);
    }
}
```

Le constructeur appelle `init()` : **c'est dans `init()` que le controller enregistre tous ses hooks**, jamais dans le constructeur.

### Le couple `render()` / `display()`

C'est le pont Controller → View du MVC. Points de contrat :

- **Nom sans extension ni chemin** : `render('page_example')` résout `MPT_PATH . 'templates/page_example.phtml'`. Le `.phtml` est ajouté par la méthode ([[plugin-templates-phtml]]). Les sous-dossiers sont acceptés : `render('admin/settings')`.
- **Chemin basé sur `MPT_PATH`**, jamais sur `$_SERVER['DOCUMENT_ROOT']` : le plugin doit fonctionner quel que soit l'emplacement de `wp-content`, en multisite comme en CLI où `DOCUMENT_ROOT` est vide.
- **`render()` retourne**, `display()` affiche. Un shortcode ou un filtre WordPress **doit retourner** sa sortie — `echo` dans un shortcode fait remonter le HTML en haut de page. `display()` n'est utilisé que pour les callbacks d'affichage (pages admin, `add_submenu_page`).
- **`$plugin` est toujours disponible** dans le template, en plus des variables passées. `extract(..., EXTR_SKIP)` garantit qu'une clé de `$var` ne peut pas l'écraser.
- **Garde anti-traversée** : `realpath()` vérifie que le fichier résolu est bien sous `templates/`, ce qui neutralise un `../` venant d'une variable.

## Exemple : retourner une page rendue

```php
class MonModule extends AbstractController
{
    public function init(): void
    {
        add_shortcode($this->plugin::PREFIX . '_page', [$this, 'shortcodePage']);
        add_action('admin_menu', [$this, 'menu']);
    }

    /** Shortcode : RETOURNE le HTML */
    public function shortcodePage(array $atts): string
    {
        return $this->render('page_exemple', ['version' => MPT_VERSION]);
    }

    /** Page admin : AFFICHE le HTML */
    public function menu(): void
    {
        add_submenu_page('bpx', MPT_NAME, MPT_NAME, 'manage_options', $this->plugin::PREFIX . '_page', function () {
            $this->display('admin/dashboard', ['version' => MPT_VERSION]);
        });
    }
}
```

Côté template `templates/page_exemple.phtml` :

```php
<?php
/* render with : $this->render('page_exemple', ['version' => '1.0.0']); */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* @var $version string */
/* @var $plugin \GBO\Wordpress\Plugins\MPT\Plugin */
?>
<div class="mpt-page">
    <p>Version : <?php echo esc_html($version); ?></p>
</div>
```

## Squelette d'un nouveau controller

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Controller;

class MonModule extends AbstractController
{
    public function init(): void
    {
        add_action('init', [$this, 'registerPostType']);
        add_shortcode($this->plugin::PREFIX . '_ma_liste', [$this, 'renderListe']);
    }

    public function registerPostType(): void
    {
        // ...
    }

    public function renderListe(array $atts): string
    {
        // Le métier est délégué à un service, jamais écrit ici
        $items = $this->getPlugin()->getMonService()->getItems();

        return $this->render('ma_liste', ['items' => $items]); // voir [[plugin-templates-phtml]]
    }
}
```

Puis enregistrer la classe dans `autoload.php` et l'instancier dans `Plugin::init()` :
```php
$this->controllers['mon-module'] = new \GBO\Wordpress\Plugins\MPT\Controller\MonModule($this);
```

## Exemple de référence : `src/Controller/Settings.php`

Page de réglages branchée sur le menu commun « GBonnaire » (slug `bpx`), avec Settings API.

```php
<?php

namespace GBO\Wordpress\Plugins\MPT\Controller;

use GBO\Wordpress\Plugins\MPT\Plugin;

class Settings extends AbstractController
{
    const PAGE_SETTING_GENERAL = '_page_general';
    const FIELD_A = '_field_a';

    public function init(): void
    {
        add_action('admin_init', [$this, 'load']);
        add_action('admin_menu', [$this, 'menu']);
        add_filter('plugin_action_links_' . MPT_BASENAME, [$this, 'pluginSettingsLink']);
    }

    public function pluginSettingsLink(array $links): array
    {
        $url = esc_url(add_query_arg(
            'page', $this->plugin::PREFIX . self::PAGE_SETTING_GENERAL,
            admin_url('admin.php')
        ));
        $links[] = '<a href="' . $url . '">Réglages</a>';
        return $links;
    }

    public function load(): void
    {
        add_settings_section('mpt_setting_section', 'example', null, $this->plugin::PREFIX . self::PAGE_SETTING_GENERAL);

        register_setting($this->plugin::PREFIX . self::PAGE_SETTING_GENERAL, $this->plugin::PREFIX . self::FIELD_A, [
            'type' => 'string',
            'sanitize_callback' => [$this, 'sanitizeFieldA'],
            'default' => ''
        ]);
        add_settings_field(
            $this->plugin::PREFIX . self::FIELD_A,
            "Field A",
            [$this, 'fieldA'],
            $this->plugin::PREFIX . self::PAGE_SETTING_GENERAL,
            'mpt_setting_section'
        );
    }

    public function menu(): void
    {
        // Crée le menu éditeur commun s'il n'existe pas déjà
        if (menu_page_url('bpx') !== false) {
            add_menu_page($this->getPlugin()::EDITOR_NAME, $this->getPlugin()::EDITOR_NAME, 'manage_options', $this->getPlugin()::PREFIX, '', 'dashicons-editor-bold');
            add_submenu_page($this->getPlugin()::PREFIX, 'Info', 'Info', 'manage_options', $this->getPlugin()::PREFIX, function () {
                echo "<div class='wrap'><h2>GBonnaire extensions</h2><p>Cliquez sur l'extension dans le menu pour la paramétrer</p>"
                   . apply_filters($this->getPlugin()::PREFIX . '_plugin_info', '') . "</div>";
            });
        }

        add_submenu_page(
            'bpx',
            "Paramètres Général - " . MPT_NAME,
            MPT_NAME . ' - Général',
            'manage_options',
            self::PAGE_SETTING_GENERAL,
            [$this, 'pageGeneral']
        );
    }

    public function pageGeneral(): void
    {
        echo "<div class='wrap'>";
        echo '<h2>Paramètres de l\'extension : ' . esc_html(MPT_NAME) . '</h2>';
        settings_errors();
        echo '<form method="post" action="options.php">';
        settings_fields($this->plugin::PREFIX . self::PAGE_SETTING_GENERAL);
        do_settings_sections($this->plugin::PREFIX . self::PAGE_SETTING_GENERAL);
        submit_button();
        echo '</form>';
    }

    public function fieldA(): void
    {
        $value = get_option($this->plugin::PREFIX . self::FIELD_A, '');
        echo '<input type="text" style="width: 400px;" name="' . esc_attr($this->plugin::PREFIX . self::FIELD_A) . '" value="' . esc_attr($value) . '" placeholder="xxxxxxxxxxxxxxxx" />';
        echo '<p class="description">Description field.</p>';
    }

    public function sanitizeFieldA($input): string
    {
        return is_string($input) ? trim($input) : '';
    }
}
```

**Points à reproduire :**
- Les clés d'options sont des constantes de classe **suffixes** (`'_field_a'`), toujours concaténées à `Plugin::PREFIX` à l'usage → nom réel de l'option : `mpt_field_a`.
- Chaque `register_setting` a son `sanitize_callback`.
- Échappement systématique en sortie : `esc_html`, `esc_attr`, `esc_url`.
- La lecture d'une option depuis un service se fait via `get_option(Plugin::PREFIX . Settings::FIELD_A)`.