<?php

namespace GBO\Wordpress\Plugins\MPT\Service;



use GBO\Wordpress\Plugins\MPT\Service\AbstractService;
use GBO\Wordpress\Plugins\MPT\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


class DbManager extends AbstractService
{
    //const TABLE_NAME = 'here_table_name';

    /**
     * Update DB if necessary
     * @param string $version
     * @return void
     */
    public function update(string $version) {
        $currentVersion = get_option($this->plugin::PREFIX.'_version');

        if(version_compare($currentVersion, $version, '<')) {
            $this->executeUpdate($version);
            update_option($this->plugin::PREFIX.'_version', $version);
        }
    }

    /**
     * execute query SQL
     * @param string $version
     * @return void
     */
    private function executeUpdate(string $version) {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        if(version_compare($version, '1.0.0', '>=')) {
            //$table_name = $wpdb->prefix . DbManager::TABLE_NAME;
            //$sql = "CREATE TABLE $table_name ( ... ) {$charset_collate};";
            //dbDelta($sql);
        }
    }
}