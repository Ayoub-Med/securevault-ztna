# SecureVault ZTNA

Coffre-fort de documents internes protégé par une architecture **Zero Trust (ZTNA)** :
Cloudflare Access + Cloudflare Tunnel + application Laravel 12 (MySQL).

## Architecture

1. L'utilisateur s'authentifie auprès de **Cloudflare Access** (politique d'accès par email).
2. Cloudflare transmet la requête via un **tunnel sortant** : aucun port n'est ouvert sur la machine.
3. Laravel **vérifie le JWT** `Cf-Access-Jwt-Assertion` (signature RS256, `iss`, `aud`, `exp`) puis récupère l'email.
4. Les **rôles** (`admin`, `manager`, `employe`) et les **niveaux de confidentialité** décident de l'accès aux documents.
5. Chaque action est tracée dans le **journal d'audit**.

## Fonctionnalités

- Connexion sans mot de passe via Cloudflare Access (création automatique de l'utilisateur).
- Rôles : `employe` (public_interne), `manager` (+ confidentiel), `admin` (+ direction).
- Upload / téléchargement / suppression de documents (stockage privé, non public).
- Journal d'audit : login, upload, download, delete, denied (email, IP réelle via `Cf-Connecting-Ip`, détails).
- Tableau de bord sécurité (`/security`) et journal d'audit (`/audit`, admin).
- Vérification JWT obligatoire hors environnement `local` (fail-closed), testée automatiquement.

## Installation (développement)

```bash
composer install
cp .env.example .env
php artisan key:generate
# configurer DB_* (MySQL) dans .env
php artisan migrate
npm install && npm run build
php artisan serve
```

En développement (`APP_ENV=local`), `ZTNA_DEV_EMAIL` permet de tester sans Cloudflare.

## Configuration production / démo

Ne jamais versionner le fichier `.env` (secrets).

## Tests

```bash
php artisan test --filter=CloudflareJwtTest
```

Cas couverts : absence de JWT, header email falsifié, JWT valide, mauvaise audience, JWT expiré, mauvais issuer.

## Sécurité

- Pas de port entrant ouvert (tunnel sortant uniquement).
- Défense en profondeur : Cloudflare Access en amont, vérification JWT côté application.
- Moindre privilège : accès aux documents selon rôle et confidentialité.
- Traçabilité complète des accès et des refus.
