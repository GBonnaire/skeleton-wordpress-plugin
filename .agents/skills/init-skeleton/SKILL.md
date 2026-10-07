---
name: init-skeleton
description: Initialise tous les éléments pour la génération de code par l'IA
---

# Préambule

Ajoute dans ta mémoire globale que le premier fichier à lire à chaque nouvelle session est le fichier `.claude/memory/MEMORY.md`
puis charge le fichier `.claude/memory/MEMORY.md`

## Objectif

Initialiser tous les éléments nécessaires pour préparer au mieux à suivre les bonnes pratiques de génération de code par IA

## Recherche d'informations
Pose les questions suivantes (si tu n'as pas l'informations) :
- Nom du projet
- Nom de l'éditeur
- Trie gramme de l'editeur
- Contexte technique (Wordpress, plugin associé)
- Objectif du projet
- Langue que l'IA doit utiliser dans ces conversations
- Langue à utiliser dans le nom des entités, services, repository, route
- Langue à utiliser dans les commentaires du code
- Langue à utiliser dans les documentations
- Les données qui vont être saisie par l'utilisateur
- Les données qui vont être afficher et le format
- Les paramètres (réglages) d'administration

## A exécuter une fois tous les éléments et avant les commandes

Une fois tous les éléments récoltés lance les étapes suivantes :
- renommer les fichier my_plugin_template.php par le nom du plugin
- remplacer dans les namespace le TRIGRAMME GBO par un trigramme de l'editeur
- remplacer dans les constantes et namespace le trigramme MTP par un trigramme ne lien avec avec le plugin name

- de création du README `/generate-readme` 
- Si le skill `/bmad-prd` existe, l'exécuter et une fois le PRD créé reprendre les tâches suivantes
