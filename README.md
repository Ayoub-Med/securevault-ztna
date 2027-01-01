# SecureVault ZTNA

Coffre-fort Laravel 12 pour des documents internes. Cloudflare Access authentifie les personnes; Laravel contrôle ensuite le JWT Cloudflare, l’état du compte, les permissions et la confidentialité de chaque fichier.

## Fonctionnalités

- Connexion sans mot de passe par Cloudflare Access; les nouveaux comptes attendent une approbation.
- Rôles `employe`, `manager` et `admin`, permissions supplémentaires attribuables par un administrateur.
- Documents privés téléversés, téléchargés et supprimés avec contrôle de confidentialité.
- Journal d’audit et tableau de bord sécurité.
- Jeu de démonstration local, protégé par un refus explicite hors de `APP_ENV=local`.

## Architecture

```mermaid
flowchart LR
    U[Utilisateur] --> A[Cloudflare Access]
    A -->|JWT signé RS256| T[Cloudflare Tunnel]
    T --> L[Laravel SecureVault]
    L -->|vérifie signature, issuer, audience et expiration| J[Clés publiques JWKS Cloudflare]
    L --> P[Contrôles de compte, rôle et confidentialité]
    P --> D[(Base de données)]
    P --> F[(Stockage privé des fichiers)]
    P --> AU[Journal d'audit]
```

## Installation locale

Prérequis : PHP 8.2+, Composer, Node.js/npm et SQLite (ou MySQL).

```bash
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan db:seed
php artisan serve
```

L’application est alors disponible sur `http://127.0.0.1:8000`. Le seeder ne modifie rien hors environnement `local`; il utilise `firstOrNew` et ne supprime aucune donnée. Pour MySQL, remplacez les paramètres `DB_*` dans votre fichier local `.env` avant `php artisan migrate`.

## Configuration

Copiez `.env.example` dans `.env`, puis configurez les valeurs sur votre machine. Ne publiez jamais `.env` et ne partagez pas `APP_KEY`.

- `APP_ENV=local` active les routes de démonstration et l’identité `ZTNA_DEV_EMAIL`.
- `ZTNA_ADMIN_EMAILS` accepte une liste d’adresses séparées par des virgules; elles sont normalisées en minuscules et reçoivent le rôle administrateur à leur première connexion.
- Hors de `local`, le JWT est toujours obligatoire, même si `ZTNA_REQUIRE_JWT=false`.
- `ZTNA_TEAM_DOMAIN` est le domaine Cloudflare Access sans `https://`.
- `ZTNA_AUD` est l’Audience (AUD) Tag de l’application Access.
- `TRUSTED_PROXIES` liste les adresses IP de proxies de confiance, séparées par des virgules. En local, SecureVault garde le proxy appelant de confiance.
- `FILESYSTEM_DISK=local` conserve les fichiers sous `storage/app/private`.

## Démonstration locale

Le seeder crée des comptes fictifs actifs :

| Adresse | Rôle | Accès |
| --- | --- | --- |
| `demo.admin@securevault.test` | Administrateur | Tous les documents, utilisateurs et audit |
| `demo.manager@securevault.test` | Manager | Documents internes et confidentiels, tableau sécurité |
| `demo.employe@securevault.test` | Employé | Documents internes |

Choisissez un compte avec `/dev/as/demo.admin@securevault.test`, `/dev/as/demo.manager@securevault.test` ou `/dev/as/demo.employe@securevault.test`. `/dev/reset` revient à `ZTNA_DEV_EMAIL`. Ces routes ne sont enregistrées qu’en environnement local. Les fichiers créés sont des exemples texte fictifs.

Pour recréer les tables dans une base de développement vide, utilisez `php artisan migrate`; pour ajouter/réconcilier les données fictives, utilisez `php artisan db:seed`. N’utilisez pas les commandes `migrate:fresh`, `migrate:refresh` ou `db:wipe` sur une base contenant des données utiles.

## Déploiement Cloudflare

1. Créez une application Cloudflare Access et une politique autorisant les adresses prévues.
2. Configurez le domaine d’équipe et l’AUD Tag dans l’environnement Laravel (`ZTNA_TEAM_DOMAIN`, `ZTNA_AUD`).
3. Créez un tunnel Cloudflare sortant qui achemine le nom d’hôte public vers le serveur web Laravel. N’exposez pas le serveur directement sur Internet.
4. Définissez `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, `APP_KEY` et les paramètres de base de données/stockage dans l’environnement d’exécution.
5. Définissez `ZTNA_ADMIN_EMAILS` avec au moins une adresse vérifiée et configurez `TRUSTED_PROXIES` selon les proxies réellement utilisés.
6. Installez les dépendances et préparez l’application : `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, puis `php artisan migrate --force`.
7. Vérifiez `/up`, l’authentification Access et les journaux. Ne lancez pas le seeder de démonstration en production : il refusera de s’exécuter.

## Sécurité

- Laravel valide la signature RS256 et les claims `iss`, `aud` et `exp` du JWT Cloudflare.
- Les clés JWKS sont mises en cache; un renouvellement déclenché par un `kid` inconnu est limité à une fois par minute.
- Les comptes désactivés sont bloqués; les comptes en attente n’accèdent pas aux pages métier.
- Les contrôles d’accès aux fichiers sont côté serveur et les fichiers restent sur un disque privé.
- Les opérations importantes et refus sont inscrits dans le journal d’audit.
- Les routes `/dev/` ne sont présentes qu’en environnement local.

## Tests

`phpunit.xml` configure SQLite en mémoire (`DB_DATABASE=:memory:`), séparée de la base de développement.

```bash
php artisan config:clear
php artisan test
```

La suite couvre notamment le JWT, l’absence des routes locales hors `local`, les rôles, les niveaux de confidentialité, la pagination et le garde-fou du seeder.
