# Memory Index

- [TODO](todo.md) - Liste des choses à faire avant de traiter les nouvelles demandes
- [Architecture MVC du plugin](project_plugin_architecture.md) — arborescence de référence (my_plugin_template), rôle de chaque dossier, conventions de namespace
- [Bootstrap du plugin](reference_plugin_bootstrap.md) — fichier racine, autoload.php manuel, Plugin.php (registre controllers/services)
- [Pattern Controller](reference_plugin_controller_pattern.md) — AbstractController + hooks WP, exemple complet Settings
- [Pattern Service](reference_plugin_service_pattern.md) — AbstractService, enregistrement paresseux, DbManager et migrations
- [Templates .phtml](reference_plugin_templates_phtml.md) — les vues sont des fichiers .phtml dans templates/, rendus via render()/display()
- [Commandes WP-CLI](reference_plugin_wp_cli_commands.md) — src/Command, 1 fichier par commande wp, enregistrement conditionnel
- [Model / Dto / Utils / Elementor](reference_plugin_model_dto_utils.md) — entités BDD, DTO, helpers statiques, widgets Elementor
- [WordPress Docker URL](reference_wordpress_url.md) — WordPress accessible via `wordpress:80` (pas localhost:8080)
- [DB schema → version bump obligatoire](feedback_db_schema_version_bump.md) — toute modif de Service/DbManager.php nécessite d'incrémenter la constante de version du plugin