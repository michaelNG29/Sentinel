# Crovia Sentinel

Crovia Sentinel est une application Laravel de gestion de sécurité citoyenne. Elle combine un portail public, une API mobile/web et un back-office Filament pour suivre les incidents, alertes SOS, agences d'intervention, personnes disparues, zones de risque et notifications.

## Stack

- PHP 8.2+
- Laravel 12
- Filament 5
- Livewire 4
- Laravel Sanctum
- Laravel Reverb
- PostgreSQL en environnement local
- Vite, Tailwind CSS

## Modules principaux

- Portail citoyen: accueil, signalement, carte, alertes, agences, hôpitaux, ambulances.
- API: authentification, incidents, SOS, personnes disparues, agences.
- Administration Filament: utilisateurs, incidents, dispatches, régions, villes, risk zones, prédictions, notifications et paramètres.
- Jobs/services: dispatch, notifications, prédictions, zones de risque, météo, géocodage.

## Installation locale

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
```

Configure ensuite `.env` selon ta base de données locale. Le projet utilise actuellement PostgreSQL dans l'environnement local existant.

## Lancement

Serveur Laravel:

```bash
php artisan serve
```

Assets frontend:

```bash
npm.cmd run dev
```

Build frontend:

```bash
npm.cmd run build
```

Sur Windows, utiliser `npm.cmd` évite le blocage PowerShell lié à `npm.ps1` quand l'exécution de scripts est désactivée.

## API

Les routes API sont sous `/api`.

Endpoints publics:

- `POST /api/register`
- `POST /api/login`

Endpoints protégés par Sanctum:

- `GET /api/me`
- `POST /api/logout`
- `/api/incidents`
- `/api/sos-alerts`
- `/api/missing-persons`
- `/api/agencies`

Utilise le token retourné par login/register avec l'en-tête:

```http
Authorization: Bearer <token>
```

## Back-office

Le panel Filament est disponible sur:

```text
/admin
```

## Vérifications

```bash
php artisan route:list --except-vendor
php artisan test
npm.cmd run build
```

## Notes de maintenance

- Ne pas mettre les routes API dans `routes/web.php`; utiliser `routes/api.php`.
- Les contrôleurs API doivent retourner du JSON et être protégés par Sanctum quand ils manipulent des données métier.
- Les Form Requests doivent garder `authorize()` cohérent avec les règles d'accès.
- Si le build Vite échoue dans OneDrive avec une erreur `EPERM`, vérifier les permissions OneDrive ou déplacer le projet vers un dossier local non synchronisé.
