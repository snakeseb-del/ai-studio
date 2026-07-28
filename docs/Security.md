# Security

AI Development Studio est conçu pour être exécuté dans le contexte du site hôte.

- Les services sont chargés uniquement depuis `AI-Development-Studio/`.
- Les chemins sont résolus de manière relative au bootstrap.
- Les erreurs sont capturées pour éviter de casser l'application hôte.

Veillez à protéger l'accès aux routes d'administration si vous exposez le studio en production.
