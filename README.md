# TP Docker PHP / Apache

Application pédagogique PHP servie par Apache, livrée en deux images versionnées : `1.0.0` et `1.1.0`.

Le formateur peut reconstruire et lancer le projet uniquement à partir de ce dépôt, sans fichier caché. Copier `.env.example` vers `.env` suffit.

## Prérequis

- Docker Desktop (Windows) ou Docker Engine + Compose
- Ports locaux : `8080` par défaut

## Structure

```text
.
├── index.php
├── info.php
├── health.php
├── Dockerfile
├── .dockerignore
├── compose.yaml
├── .env.example
├── README.md
├── docs/
│   ├── procedure-deploiement.md
│   └── retour-experience.md
└── preuves/
    ├── 01-docker-windows.png
    ├── 02-image-1-0.png
    ├── 03-version-1-1.png
    ├── 04-registre.png
    └── 05-rollback.png
```

## Lancement rapide

```powershell
Copy-Item .env.example .env
docker compose up -d --build
Invoke-WebRequest http://localhost:8080 -UseBasicParsing
Invoke-RestMethod http://localhost:8080/health.php
Invoke-WebRequest http://localhost:8080/info.php -UseBasicParsing
```

Pages :

- `/` : accueil et version applicative
- `/info.php` : informations non sensibles
- `/health.php` : JSON de santé

## Versions

| Tag | Rôle |
| --- | --- |
| `1.0.0` | Version de référence, utilisée pour le rollback |
| `1.1.0` | Version déployée avant le rollback, avec la page d’information |

Les images publiées :

- `docker.io/jersohn/mon-app-php:1.0.0`
- `docker.io/jersohn/mon-app-php:1.1.0`

Pour utiliser le registre au lieu du build local :

```powershell
$env:IMAGE_NAME = "jersohn/mon-app-php"
$env:APP_VERSION = "1.1.0"
docker compose pull
docker compose up -d
```

## Documentation

- Procédure complète : [docs/procedure-deploiement.md](docs/procedure-deploiement.md)
- Retour d’expérience : [docs/retour-experience.md](docs/retour-experience.md)
