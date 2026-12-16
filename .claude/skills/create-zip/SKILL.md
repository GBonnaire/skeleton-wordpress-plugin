---
name: create-zip
description: 'Permet de créer un fichier ZIP du plugin wordpress'
---

Avant de créer un fichier ZIP, tu dois :
- Changer le numéro de version dans le fichier php et le README présent dans `plugin` avec la version fournie par l'utilisateur. Si la version n'est pas fournie, alors demander à l'utilisateur si les modifications sont Mineures (Fix), Evolution (Feature) ou Majeur (Breaking).
    * Si les modifications sont mineures, ajouter un point de version mineur à la version actuelle (SemVer). 
    * Si les modifications sont évolution, Mettre la mineur à 0 ajouter un point de version feature à la version actuelle (SemVer). 
    * Si les modifications sont majeures, ajouter un point de version à la version majeur et remettre à 0 la mineur et la feature (SemVer).
- Créer un zip qui portera le nom normalisé .zip sans accent et sans espace du plugin disponible dans le README.md en suivant cette commande : `cd plugin && zip -r ../{nom du fichier zip} . -x ".DS_Store" && cd ..`
- Mettre le fichier zip directement dans le dossier /var/www/app 
