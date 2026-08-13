---
name: plugin-templates-phtml
description: Les vues du plugin sont des fichiers .phtml dans templates/ — squelette, rendu et règles d'échappement
metadata:
  type: reference
---

Couche View de [[plugin-architecture]].

## Extension : `.phtml`, jamais `.php`

Tous les fichiers du dossier `templates/` portent l'extension **`.phtml`**. C'est ce qui distingue une vue (HTML + echo) d'une classe PHP. Un fichier `templates/*.php` est une erreur de convention.

Nommage : `snake_case.phtml` (`page_example.phtml`, `form_login.phtml`, `partial_row.phtml`).

## Squelette d'un template

```php
<?php

/* render with : $this->render('page_example', ['version' => '1.0.0']); */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/* @var $version string */
/* @var $plugin \GBO\Wordpress\Plugins\MPT\Plugin */

?>

<!-- here your html -->
```

Trois éléments obligatoires, dans cet ordre :
1. Un commentaire en tête indiquant **comment le template est rendu** (avec ses variables).
2. Le garde `ABSPATH`.
3. Les annotations `/* @var $nom Type */` pour chaque variable attendue → autocomplétion PhpStorm et contrat d'interface explicite du template.

## Rendu depuis un controller

Unique point d'entrée : `AbstractController::render()` / `display()`, détaillés dans [[plugin-controller-pattern]].

```php
// Retourne le HTML — shortcodes, filtres, blocs Elementor
return $this->render('page_example', ['version' => MPT_VERSION]);

// Affiche directement — callbacks de page admin
$this->display('admin/dashboard', ['version' => MPT_VERSION]);
```

- Le nom est passé **sans extension et sans chemin** : `render()` préfixe par `MPT_PATH . 'templates/'` et suffixe par `.phtml`.
- Les sous-dossiers sont autorisés : `render('admin/dashboard')` → `templates/admin/dashboard.phtml`.
- `$plugin` est injecté automatiquement dans tout template, en plus des variables passées.
- Ne pas utiliser `include` direct : `render()` porte la garde anti-traversée de chemin et la gestion d'erreur. (toléré l'usage de wc_get_template si plus pertinentn que render)

## Règles

- **Un template n'est jamais appelé directement** par une URL : le garde `ABSPATH` + le dossier hors `assets/` l'en empêchent. Il est toujours rendu par un controller.
- **Aucune logique métier** dans un `.phtml` : pas de `$wpdb`, pas d'appel de service, pas de requête. Les données arrivent déjà prêtes, sous forme de DTO ou de Model (voir [[plugin-model-dto-utils]]).
- Seuls sont autorisés : boucles `foreach`, conditions d'affichage, échappement.
- **Échappement systématique en sortie** : `esc_html()` pour du texte, `esc_attr()` pour un attribut, `esc_url()` pour une URL, `wp_kses_post()` pour du HTML riche.
- Les assets (`assets/css`, `assets/js`) ne sont **jamais** inclus par balise `<link>`/`<script>` dans le template : ils passent par `wp_enqueue_style`/`wp_enqueue_script` depuis le controller, avec `MPT_URL` et `MPT_VERSION`.