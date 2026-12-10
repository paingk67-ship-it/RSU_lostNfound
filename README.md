# RIC Lost & Found

A Laravel application for reporting and browsing lost and found items on campus.
The `docs/` directory contains a static project preview that can be hosted on
GitHub Pages.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm

## Run locally

From the project directory:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open the local URL printed by `php artisan serve`.

The database seeder creates demo accounts and sample reports. Use seeded accounts
only when local demo seeding is enabled. Add a private local password to `.env`:

```ini
DEMO_SEEDING_ENABLED=true
DEMO_PASSWORD=choose-a-strong-local-password
```

Then run `php artisan db:seed`. Demo seeding is restricted to the local
environment and is skipped in production. The sample accounts use
`admin@example.test`, `student.one@example.test`, and `student.two@example.test`
with the password you set above.

## Publish the static preview with GitHub Pages

Create a **public** repository on GitHub named `lost-found`, then run these
commands from this project directory. Replace the URL with the repository's
HTTPS URL:

```powershell
git remote add origin https://github.com/USERNAME/REPOSITORY.git
git add .
git status
git -c user.email="GITHUB_NOREPLY_EMAIL" commit -m "Prepare lost and found app"
git push -u origin main
```

Get `GITHUB_NOREPLY_EMAIL` from GitHub Settings > Emails. Review `git status`
before committing. Never add `.env`, database contents, or credentials to Git.

Then enable Pages in the repository:

1. Open **Settings > Pages**.
2. Under **Build and deployment**, choose **Deploy from a branch**.
3. Select branch `main` and folder `/docs`, then save.
4. GitHub will show the Pages URL in the same settings screen.

GitHub Pages only hosts static files. The `docs/` preview has no sign-in,
report submission, search backend, or database. To make the full Laravel app
live, deploy it separately to a PHP/Laravel host and configure its database and
secrets there. Never copy your local `.env` or `APP_KEY` to GitHub.
