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
            'page', $this->plugin::PREFIX.self::PAGE_SETTING_GENERAL,
            admin_url('admin.php')
        ));
        $settings_link = '<a href="' . $url . '">Réglages</a>';
        $links[] = $settings_link;
        return $links;
    }

    public function load(): void
    {
        // Section
        add_settings_section('mpt_setting_section', 'example', null, $this->plugin::PREFIX.self::PAGE_SETTING_GENERAL);

        // Field A
        register_setting($this->plugin::PREFIX.self::PAGE_SETTING_GENERAL, $this->plugin::PREFIX.self::FIELD_A, [
            'type' => 'string',
            'sanitize_callback' => [$this, 'sanitizeFieldA'],
            'default' => ''
        ]);
        add_settings_field(
            $this->plugin::PREFIX.self::FIELD_A,
            "Field A",
            [$this, 'fieldA'],
            $this->plugin::PREFIX.self::PAGE_SETTING_GENERAL,
            'mpt_setting_section'
        );
    }

    public function menu(): void
    {
        // Create/attach to GBonnaire main menu
        if (menu_page_url('bpx') !== false) {
            add_menu_page($this->getPlugin()::EDITOR_NAME, $this->getPlugin()::EDITOR_NAME, 'manage_options', $this->getPlugin()::PREFIX, '', 'dashicons-editor-bold');
            add_submenu_page($this->getPlugin()::PREFIX, 'Info', 'Info', 'manage_options', $this->getPlugin()::PREFIX, function () {
                echo "<div class='wrap'><h2>GBonnaire extensions</h2><p>Cliquez sur l'extension dans le menu pour la paramétrer</p>" . apply_filters($this->getPlugin()::PREFIX.'_plugin_info', '') . "</div>";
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
        settings_fields($this->plugin::PREFIX.self::PAGE_SETTING_GENERAL);
        do_settings_sections($this->plugin::PREFIX.self::PAGE_SETTING_GENERAL);
        submit_button();
        echo '</form>';
    }

    public function fieldA(): void
    {
        $value = get_option($this->plugin::PREFIX.self::FIELD_A, '');
        echo '<input type="text" style="width: 400px;" name="' . esc_attr($this->plugin::PREFIX.self::FIELD_A) . '" value="' . esc_attr($value) . '" placeholder="xxxxxxxxxxxxxxxx" />';
        echo '<p class="description">Description field.</p>';
    }

    public function sanitizeFieldA($input): string
    {
        $input = is_string($input) ? trim($input) : '';
        return $input;
    }
}
