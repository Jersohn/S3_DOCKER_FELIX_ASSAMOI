# Retour d’expérience

Ce TP m’a permis de passer d’un lancement manuel de conteneur à un déploiement reproductible avec Dockerfile et Compose. Au début, l’application PHP/Apache fonctionnait déjà en `docker run`, mais plusieurs erreurs ont montré que le fichier Compose et l’environnement local devaient être traités avec autant de rigueur que le code.

La première difficulté a été l’indentation de `compose.yaml`. Des clés comme `context`, `image` ou `APP_VERSION` étaient lues comme des services, d’où le message `must be a mapping`. Après correction, un second blocage est apparu : le port `8080` était encore occupé par un ancien conteneur de développement. Compose a créé le service, mais le mapping `8080->80` n’était pas réellement publié. Le conteneur était `healthy` en interne, alors que `localhost:8080` refusait la connexion. Le diagnostic utile a été de comparer `docker compose ps`, les logs Apache et `docker inspect`, puis de recréer le service une fois le port libéré.

La publication vers Docker Hub a aussi demandé une authentification adaptée. Le login a d’abord échoué avec le mot de passe du compte, puis le push a été refusé parce que le jeton n’avait pas les droits d’écriture. Un Personal Access Token **Read & Write** a résolu le problème. Enfin, après restauration du terminal, `$DockerUser` était vide et `docker push` renvoyait `invalid reference format`.

Ces incidents m’ont appris à vérifier l’image réellement exécutée, pas seulement le tag prévu, et à documenter le rollback de `1.1.0` vers `1.0.0` comme une opération contrôlée : changer `APP_VERSION`, recréer le service, puis revalider `/`, `/info.php` et `/health.php`.
