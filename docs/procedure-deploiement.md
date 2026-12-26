# Procédure de déploiement, diagnostic, mise à jour, rollback et nettoyage

Toutes les commandes se lancent depuis la racine du projet, dans PowerShell.

## 1. Lancement

```powershell
Copy-Item .env.example .env
docker compose config
docker compose up -d --build
docker compose ps
```

Vérifications :

```powershell
Invoke-WebRequest http://localhost:8080/ -UseBasicParsing
Invoke-WebRequest http://localhost:8080/info.php -UseBasicParsing
Invoke-RestMethod http://localhost:8080/health.php
```

Le service est prêt lorsque `docker compose ps` affiche `healthy` et que `/health.php` renvoie `"status":"ok"`.

## 2. Construction des images 1.0.0 et 1.1.0

```powershell
docker build --build-arg APP_VERSION=1.0.0 -t mon-app-php:1.0.0 -t jersohn/mon-app-php:1.0.0 .
docker build --build-arg APP_VERSION=1.1.0 -t mon-app-php:1.1.0 -t jersohn/mon-app-php:1.1.0 .
docker images mon-app-php
docker images jersohn/mon-app-php
```

## 3. Publication dans le registre

```powershell
docker login --username jersohn
docker push jersohn/mon-app-php:1.0.0
docker push jersohn/mon-app-php:1.1.0
```

Utiliser un Personal Access Token Docker Hub avec la permission **Repo Read & Write**.

## 4. Diagnostic

```powershell
docker compose ps
docker compose logs --tail 50
docker inspect tp-php-web-1 --format "Image={{.Config.Image}} Id={{.Image}} Status={{.State.Status}} Health={{.State.Health.Status}}"
docker port tp-php-web-1
```

Points de contrôle :

- le conteneur doit publier `8080->80`
- l’image réellement exécutée doit correspondre au tag attendu (`mon-app-php:1.1.0` puis `mon-app-php:1.0.0`)
- `/health.php` doit répondre en HTTP 200

Si `localhost:8080` refuse la connexion alors que le conteneur est `healthy`, vérifier le mapping de port. Un ancien conteneur peut occuper `8080`, ou un démarrage précédent a échoué avec `port is already allocated`.

## 5. Déploiement de 1.1.0

Dans `.env` :

```text
APP_VERSION=1.1.0
APP_PORT=8080
IMAGE_NAME=mon-app-php
```

Puis :

```powershell
docker compose up -d --build --force-recreate
docker compose ps
docker inspect tp-php-web-1 --format "{{.Config.Image}}"
Invoke-WebRequest http://localhost:8080/ -UseBasicParsing
Invoke-WebRequest http://localhost:8080/info.php -UseBasicParsing
Invoke-RestMethod http://localhost:8080/health.php
```

La page d’accueil doit afficher la version `1.1.0`. L’image exécutée doit être `mon-app-php:1.1.0`.

## 6. Rollback vers 1.0.0

Dans `.env` :

```text
APP_VERSION=1.0.0
APP_PORT=8080
IMAGE_NAME=mon-app-php
```

Puis :

```powershell
docker compose up -d --force-recreate
docker compose ps
docker inspect tp-php-web-1 --format "{{.Config.Image}}"
Invoke-WebRequest http://localhost:8080/ -UseBasicParsing
Invoke-RestMethod http://localhost:8080/health.php
```

Le rollback est validé si :

- l’image exécutée est `mon-app-php:1.0.0`
- la page d’accueil affiche `1.0.0`
- `/health.php` répond toujours `ok`

## 7. Nettoyage

Arrêter la pile en conservant les images :

```powershell
docker compose down
```

Supprimer aussi les images locales du TP :

```powershell
docker compose down --rmi local
docker image rm mon-app-php:1.0.0 mon-app-php:1.1.0 jersohn/mon-app-php:1.0.0 jersohn/mon-app-php:1.1.0
```
