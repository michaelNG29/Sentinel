# Crovia Sentinel Mobile

Application mobile Flutter connectee a l'API Laravel Crovia Sentinel.

## API Laravel

Par defaut l'app pointe vers :

```bash
http://10.0.2.2:8000/api
```

Cette adresse fonctionne pour l'emulateur Android quand Laravel tourne sur le PC.
Pour un telephone physique ou Flutter desktop, lancez l'app avec l'adresse de votre serveur :

```bash
flutter run --dart-define=CROVIA_API_URL=http://VOTRE_IP:8000/api
```

Les comptes mobiles utilisent les memes endpoints que le site public :

- `POST /api/register`
- `POST /api/login`
- `GET /api/me`
- `POST /api/incidents`
- `POST /api/sos-alerts`
- `POST /api/missing-persons`

## Getting Started

This project is a starting point for a Flutter application.

A few resources to get you started if this is your first Flutter project:

- [Lab: Write your first Flutter app](https://docs.flutter.dev/get-started/codelab)
- [Cookbook: Useful Flutter samples](https://docs.flutter.dev/cookbook)

For help getting started with Flutter development, view the
[online documentation](https://docs.flutter.dev/), which offers tutorials,
samples, guidance on mobile development, and a full API reference.
