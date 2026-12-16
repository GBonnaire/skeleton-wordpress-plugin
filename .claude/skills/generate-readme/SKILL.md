---
name: generate-readme
description: 'Permet de créer un readme complet pour un projet plugin Wordpress'
---


Analyse ce projet Wordpress et génère un README.md complet et professionnel en français technique.

Objectif ce readme doit intégrer :
- Nom du projet / plugins
- Structure du projet
- Configuration requise
- Commandes disponibles

**STRUCTURE OBLIGATOIRE DU README :**

# [Nom du Projet]
Archive : [Nom de l'archive ZIP]
Version : [Version du projet]

[Description courte du projet - 1-2 lignes]

Git : [URL du repository si trouvé dans .git/config]

## Structure du projet
[Lister TOUS les fichiers et dossiers du projet]

## Commands
[Lister TOUTES les commandes client wordpress + description + usage en lien avec le projet]

---

INSTRUCTIONS D'ANALYSE :

1. Commence par explorer la structure du projet du répertoire `plugin` avec `ls -la`
2. Analyse le fichier php du répertoire plugin (pas le autoload.php)
3. Si .git/config existe, extrais l'URL du repository

IMPORTANT :
- Ajoute des commentaires explicatifs pour les configurations complexes
- Si une info n'est pas trouvée, marque [À définir] plutôt que de l'inventer
- Respecte EXACTEMENT la structure fournie ci-dessus
- Écris tout en français sauf les commandes et code
