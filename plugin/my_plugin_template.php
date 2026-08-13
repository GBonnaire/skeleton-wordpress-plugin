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
// Human readable name for menus
if (!defined('MPT_NAME')) { define( 'MPT_NAME', 'My Plugin Template' ); }
// Root file
define( 'MPT_FILE', __FILE__ );
// Basename for settings links/pages
if (!defined('MPT_BASENAME')) { define( 'MPT_BASENAME', dirname(plugin_basename(__FILE__)) ); }
// Paths
define( 'MPT_PATH', plugin_dir_path( MPT_FILE ) );
define( 'MPT_URL', plugin_dir_url( MPT_FILE ) );

include __DIR__ . '/autoload.php';

function MPT_load() {
    new \GBO\Wordpress\Plugins\MPT\Plugin();
}
add_action( 'plugins_loaded', 'MPT_load' );

// Make DEBUG on DEV (kept same helpers as other GBO plugins)
if ( ! function_exists( 'bpx_dd' ) ) {
    function bpx_dd($var, $die = true) {
        ini_set("highlight.keyword", "#a50000;  font-weight: bolder");
        ini_set("highlight.string", "#5825b6; font-weight: lighter; ");
        ob_start();
        echo "</script><hr>";
        highlight_string("<?php\n" . var_export($var, true) . "?>");
        $highlighted_output = ob_get_clean();
        $highlighted_output = str_replace( ["&lt;?php","?&gt;"] , '', $highlighted_output );
        echo $highlighted_output;
        if($die) { die(); }
    }
}
