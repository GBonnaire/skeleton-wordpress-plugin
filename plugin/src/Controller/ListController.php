<?php

namespace GBO\Wordpress\Plugins\MPT\Controller;

use GBO\Wordpress\Plugins\MPT\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// La classe WP_List_Table est disponible dans l’administration WordPress.
// Le chargement conditionnel évite un error lors du chargement du plugin côté frontend.
if ( ! class_exists( 'WP_List_Table' ) && file_exists( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' ) ) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

if ( class_exists( 'WP_List_Table' ) ) {
    class ExampleListTable extends \WP_List_Table
    {
        private const PER_PAGE = 2;

        public function __construct( array $items = [] )
        {
            parent::__construct([
                'slug' => 'mpt_example_list',
                'singular' => 'example',
                'plural' => 'examples',
                'ajax' => false,
            ]);

            $this->items = $items;
        }

        /**
         * Classes appliquées à la table WordPress.
         */
        public function get_table_classes(): array
        {
            return [
                'widefat',
                'fixed',
                'striped',
                'mpt-example-list',
            ];
        }

        /**
         * Colonnes de la liste.
         */
        public function get_columns(): array
        {
            return [
                'title' => __( 'Titre', 'default' ),
                'author' => __( 'Auteur', 'default' ),
                'status' => __( 'Statut', 'default' ),
                'updated_at' => __( 'Dernière mise à jour', 'default' ),
                'actions' => __( 'Actions', 'default' ),
            ];
        }

        /**
         * Préparation des données et de la pagination.
         */
        public function prepare_items(): void
        {
            $totalItems = count($this->items);
            $perPage = self::PER_PAGE;
            $currentPage = $this->get_pagenum();
            $totalPages = (int) ceil($totalItems / $perPage);

            if ($totalPages < 1) {
                $totalPages = 1;
            }
            if ($currentPage > $totalPages) {
                $currentPage = $totalPages;
            }

            $start = ($currentPage - 1) * $perPage;
            $this->items = array_slice($this->items, $start, $perPage);

            $this->set_pagination_args([
                'total_items' => $totalItems,
                'per_page' => $perPage,
                'total_pages' => $totalPages,
                'recount' => true,
            ]);
        }

        /**
         * Colonne principale de la table.
         */
        public function column_title( $item ): string
        {
            return esc_html($item['title']);
        }

        /**
         * Actions disponibles pour chaque ligne.
         */
        public function column_actions( $item ): string
        {
            return $this->row_actions($this->getRowActions($item));
        }

        /**
         * Valeur par défaut pour une colonne inconnue.
         */
        public function column_default( $item, $column_name ): string
        {
            if ( isset($item[$column_name]) && $item[$column_name] !== '' ) {
                return esc_html((string) $item[$column_name]);
            }

            return '<span class="mpt-empty-value">' . esc_html__( '-', 'default' ) . '</span>';
        }

        /**
         * Construction des liens d’action avec un nonce WordPress.
         */
        private function getRowActions( array $item ): array
        {
            $id = (int) $item['id'];
            $postAction = Plugin::PREFIX . '_example_action';

            $editUrl = add_query_arg([
                'action' => $postAction,
                'row_action' => 'edit',
                'id' => $id,
                '_wpnonce' => wp_create_nonce('mpt_example_edit_' . $id),
            ], admin_url('admin-post.php'));

            $deleteUrl = add_query_arg([
                'action' => $postAction,
                'row_action' => 'delete',
                'id' => $id,
                '_wpnonce' => wp_create_nonce('mpt_example_delete_' . $id),
            ], admin_url('admin-post.php'));

            return [
                'edit' => '<a href="' . esc_url($editUrl) . '">' . esc_html__( 'Éditer', 'default' ) . '</a>',
                'delete' => '<a href="' . esc_url($deleteUrl) . '" class="delete">' . esc_html__( 'Supprimer', 'default' ) . '</a>',
            ];
        }
    }
}

class ListController extends AbstractController
{
    private const PAGE_SLUG = '_example_list';
    private const NOTICE_TRANSIENT = '_example_list_notice';

    public function init(): void
    {
        add_action('admin_menu', [$this, 'registerMenu']);
        add_action(
            'admin_post_' . $this->plugin::PREFIX . '_example_action',
            [$this, 'handleRowAction']
        );
    }

    /**
     * Création du menu d’administration de la liste.
     */
    public function registerMenu(): void
    {
        add_menu_page(
            __( 'Exemple de liste', 'default' ),
            __( 'Exemple de liste', 'default' ),
            'manage_options',
            $this->plugin::PREFIX . self::PAGE_SLUG,
            [$this, 'renderPage'],
            'dashicons-list-view',
            25
        );
    }

    /**
     * Rendu de la page de liste.
     */
    public function renderPage(): void
    {
        if ( ! class_exists( ExampleListTable::class ) ) {
            wp_die(esc_html__( 'La classe de liste WordPress n’est pas disponible.', 'default' ));
        }

        $table = new ExampleListTable($this->getItems());
        $table->prepare_items();

        $notice = get_transient($this->plugin::PREFIX . self::NOTICE_TRANSIENT);
        $this->display('list-table', [
            'table' => $table,
            'notice' => is_string($notice) ? $notice : null,
        ]);

        // La notice est affichée une seule fois.
        delete_transient($this->plugin::PREFIX . self::NOTICE_TRANSIENT);
    }

    /**
     * Données d’exemple servant à démontrer la structure de WP_List_Table.
     */
    private function getItems(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Premier article',
                'author' => 'Marie Dupont',
                'status' => 'Publié',
                'updated_at' => '12/02/2026',
            ],
            [
                'id' => 2,
                'title' => 'Deuxième article',
                'author' => 'Jean Martin',
                'status' => 'Brouillon',
                'updated_at' => '11/02/2026',
            ],
            [
                'id' => 3,
                'title' => 'Troisième article',
                'author' => 'Sophie Bernard',
                'status' => 'Publié',
                'updated_at' => '10/02/2026',
            ],
            [
                'id' => 4,
                'title' => 'Quatrième article',
                'author' => 'Lucas Moreau',
                'status' => 'En attente',
                'updated_at' => '09/02/2026',
            ],
        ];
    }

    /**
     * Traitement des actions de ligne : edit et delete.
     */
    public function handleRowAction(): void
    {
        if ( ! current_user_can('manage_options') ) {
            wp_die(esc_html__( 'Vous n’avez pas la permission de réaliser cette action.', 'default' ));
        }

        $rawAction = isset($_GET['row_action']) ? wp_unslash($_GET['row_action']) : '';
        $rawId = isset($_GET['id']) ? wp_unslash($_GET['id']) : '';

        $action = is_scalar($rawAction) ? sanitize_key((string) $rawAction) : '';
        $id = is_scalar($rawId) ? absint((string) $rawId) : 0;

        if ( ! in_array($action, ['edit', 'delete'], true) || $id < 1 ) {
            wp_die(esc_html__( 'Action invalide.', 'default' ));
        }

        check_admin_referer('mpt_example_' . $action . '_' . $id, '_wpnonce');

        $message = $action === 'edit'
            ? sprintf(esc_html__( 'Ligne %d ouverte (exemple).', 'default' ), $id)
            : sprintf(esc_html__( 'Ligne %d supprimée (exemple).', 'default' ), $id);

        set_transient($this->plugin::PREFIX . self::NOTICE_TRANSIENT, $message, 30);

        wp_safe_redirect(add_query_arg([
            'page' => $this->plugin::PREFIX . self::PAGE_SLUG,
            'notice' => $action,
            'id' => $id,
        ], admin_url('admin.php')));
        exit;
    }
}
