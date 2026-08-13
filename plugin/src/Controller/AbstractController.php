<?php

namespace GBO\Wordpress\Plugins\MPT\Controller;

use Exception;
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
     *
     * @param string $pathTemplate Nom du template sans extension.
     * @param array<string, mixed> $var Variables exposées au template.
     * @return void
     * @throws Exception
     */
    protected function display(string $pathTemplate, array $var = []): void
    {
        echo $this->render($pathTemplate, $var);
    }
}