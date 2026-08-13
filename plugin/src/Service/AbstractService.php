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