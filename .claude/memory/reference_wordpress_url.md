---
name: wordpress-docker-url
description: WordPress container internal URL and port mapping for this project
metadata:
  type: reference
---

WordPress est accessible en interne via `wordpress:80` (dans le container Docker).
Port mapping : `8080:80` (hôte:container).

**How to apply:** Pour tester l'accès HTTP à WordPress depuis les outils bash, utiliser `wordpress:80` plutôt que `localhost:8080`.
