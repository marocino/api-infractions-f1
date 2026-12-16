# API Formule 1 - Infractions

API sécurisée avec JWT pour gérer les écuries, les pilotes et les infractions de Formule 1. Projet Symfony 7.4 avec Doctrine et MySQL.

Projet réalisé par Yanis FANCHI et Omar DIENG.

## Membres

- Yanis FANCHI
- Omar DIENG

## Prérequis

- PHP 8.4 avec les extensions pdo_mysql, openssl, sodium, intl et mbstring
- Composer
- MySQL 8

## Installation

```bash
git clone <url-du-depot>
cd <nom-du-dossier>
composer install
```

Créer un fichier `.env.local` à la racine du projet avec la connexion à votre base :

```
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/f1_api?serverVersion=8.0&charset=utf8mb4"
```

Puis lancer les commandes suivantes :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load --no-interaction
php bin/console lexik:jwt:generate-keypair
php -S 127.0.0.1:8000 -t public public/index.php
```

L'API est alors disponible sur http://127.0.0.1:8000.

Les fixtures créent 5 écuries de 3 pilotes, des infractions et deux comptes de test.

## Comptes de test

| Email | Mot de passe | Rôle |
| --- | --- | --- |
| admin@example.com | admin1234 | ADMIN |
| user@example.com | user1234 | USER |

## Authentification

Obtenir un token :

```http
POST /api/login_check
Content-Type: application/json

{"email": "admin@example.com", "password": "admin1234"}
```

Envoyer ensuite le token dans le header `Authorization: Bearer <token>` pour toutes les autres routes.

## Routes

| Méthode | Route | Description | Accès |
| --- | --- | --- | --- |
| POST | /api/login_check | Connexion, renvoie un token JWT | Public |
| GET | /api/teams | Liste des écuries avec leurs pilotes | Connecté |
| PUT | /api/teams/{id}/drivers | Modifie les pilotes d'une écurie | Connecté |
| GET | /api/drivers/titular | Pilotes titulaires avec leur écurie | Connecté |
| GET | /api/infractions | Liste des infractions, filtres `teamId`, `driverId` et `date` (AAAA-MM-JJ) | Connecté |
| POST | /api/infractions | Ajoute une infraction à un pilote (`driverId`) ou à une écurie (`teamId`) | ADMIN |

Pour `PUT /api/teams/{id}/drivers`, le corps contient une liste `drivers`. Un pilote avec un `id` est modifié, un pilote sans `id` est ajouté.

Exemple d'infraction :

```json
{
    "driverId": 1,
    "raceName": "Grand Prix de Monaco",
    "description": "Dépassement dans la voie des stands",
    "points": 3,
    "fine": 1000
}
```

Un pilote dont les points de permis tombent à 0 passe au statut `suspendu`.

En cas d'erreur, l'API renvoie un JSON du type `{"error": "..."}` avec le code HTTP correspondant.
