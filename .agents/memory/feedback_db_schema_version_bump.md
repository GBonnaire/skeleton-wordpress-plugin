---
name: db-schema-version-bump
description: Toute modification du schéma BDD (Service/DbManager.php) nécessite une montée de version du plugin pour que dbDelta() s'applique sur le site
metadata:
  type: feedback
---

À chaque modification du schéma BDD dans `src/Service/DbManager.php` (ajout de colonne, nouvelle table, modification de type…), le numéro de version du plugin **doit** être incrémenté.

**Why:** `dbDelta()` n'est ré-exécuté que si la version change. `DbManager::update()` compare `get_option(Plugin::PREFIX . '_version')` à la constante `<TRIGRAMME>_VERSION` passée en argument depuis le constructeur de `Plugin`. Sans bump, la condition `version_compare(..., '<')` est fausse et le correctif de schéma ne s'applique jamais sur un site où le plugin est déjà activé.

**How to apply:** mettre à jour la constante `<TRIGRAMME>_VERSION` (ex. `MPT_VERSION`) dans le fichier racine du plugin **et** l'en-tête `Version:` de son docblock, à chaque modification de `DbManager.php`. Les deux valeurs doivent rester identiques. Respecter le versionnage sémantique : patch (1.0.x) pour une colonne ajoutée, minor (1.x.0) pour une nouvelle table.

Voir [[plugin-service-pattern]] pour la structure de `DbManager` et [[plugin-bootstrap]] pour l'emplacement des constantes.