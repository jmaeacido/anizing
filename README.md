# Anizing

Anizing is an invitation-only personal anime library for `anizing.kaila-app.com`. It includes catalog search, bookmarks, playback history, resume position, and authenticated byte-range video streaming.

Only add media you own or are authorized to host.

## Local setup

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The demo seed creates `owner@anizing.local` with password `change-me-now-123`. Change or remove this account immediately outside local development.

Create and email a one-use registration link:

```powershell
php artisan anizing:invite viewer@example.com --hours=72
```

Production mail uses the same Resend delivery service as `kaila-app.com`. Set `RESEND_API_KEY` and use a sender address on the verified `kaila-app.com` domain.

## Adding playable media

Put browser-compatible MP4, M4V, or WebM files in folders using this structure:

```text
storage/app/private/media/
└── Skybound Atelier/
    └── Season 01/
        ├── S01E01 - The First Map.mp4
        └── S01E02 - Beyond the Clouds.mp4
```

Then import or update the catalog:

```powershell
php artisan anizing:scan
```

Files are served only through the authenticated `/stream/{episode}` endpoint and support browser byte-range requests.

MKV, ASS subtitles, unsupported codecs, adaptive bitrate, and live transcoding require a transcoder such as Jellyfin. They are not silently exposed or converted by this application.

## Production checklist

1. Point the `anizing.kaila-app.com` DNS record to the application server.
2. Set the web root to this project's `public` directory.
3. Copy `deploy/anizing.env.production` to `.env` and generate a unique application key.
4. Set `APP_URL=https://anizing.kaila-app.com`, `SESSION_SECURE_COOKIE=true`, and keep `SESSION_DOMAIN=anizing.kaila-app.com`.
5. Run `composer install --no-dev --classmap-authoritative`, `php artisan migrate --force`, and `php artisan optimize`.
6. Configure HTTPS, a PHP worker, database backups, and storage backups. Do not expose `storage/app/private` through the web server.
7. Create the owner account securely, delete the seeded local account, and issue registration links with `php artisan anizing:invite`.

The app sends `X-Robots-Tag: noindex, nofollow, noarchive`, serves a restrictive `robots.txt`, applies a same-origin content security policy, and rate-limits authentication endpoints.
