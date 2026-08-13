<?php

namespace GBO\Wordpress\Plugins\MPT;

use GBO\Wordpress\Plugins\MPT\Service\AbstractService;
use GBO\Wordpress\Plugins\MPT\Service\DbManager;
use GBO\Wordpress\Plugins\MPT\Controller\Settings as ControllerSettings;
use GBO\Wordpress\Plugins\MPT\Service\MyService;

class Plugin
{
    const EDITOR_NAME = "Societe X";
    const PREFIX = "mpt";

    private array $controllers = [];

    /** @var array<string, AbstractService> Registered plugin services */
    private array $services = array();

    public function __construct()
    {
        $this->init();

        $db = $this->getDbManager();
        $db->update(MPT_VERSION);
    }

    private function init(): void
    {
        // Enqueue assets in WPForms builder only
        add_action('wpforms_builder_enqueues', [$this, 'enqueueBuilderAssets']);

        // Load controllers
        $this->controllers['settings'] = new ControllerSettings($this);

        $this->registerService("db", DbManager::class);

    }

    /**
     * Get the database manager service.
     *
     * @return DbManager
     */
    public function getDbManager(): DbManager
    {
        return $this->getService("db");
    }

    public function enqueueBuilderAssets(): void
    {
        // enqueue JS or CSS general to plugin
    }

    /**
     * Register a service class by name. Instantiation is lazy on first access.
     *
     * @param string $serviceName Service key (e.g. 'db').
     * @param class-string<AbstractService>|AbstractService $className Class name or instance.
     * @return void
     */
    public function registerService(string $serviceName, $className)
    {
        $this->services[strtoupper($serviceName)] = $className;
    }

    /**
     * Retrieve a registered service by its name (case-insensitive).
     *
     * @param string $serviceName Service key (e.g. 'db').
     * @return AbstractService|null The service instance if registered, otherwise null.
     */
    public function getService(string $serviceName)
    {
        if(array_key_exists(strtoupper($serviceName), $this->services)) {
            if(is_string($this->services[strtoupper($serviceName)])) {
                $this->services[strtoupper($serviceName)] = new $this->services[strtoupper($serviceName)]($this);
            }
            return $this->services[strtoupper($serviceName)];
        } else {
            return NULL;
        }
    }
}
