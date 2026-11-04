# Deploying CargoTrace

Three paths, pick one. **Railway is the recommended one** for a UAS
demo — free, fastest to set up, no cPanel fuss, gives you a public
`https://....up.railway.app` URL your lecturer can open directly.

---

## Option A — Railway (recommended, free, ~10 minutes)

### 1. Push the project to GitHub
Railway deploys from a Git repo.

```bash
cd cargotrace
git init
git add .
git commit -m "Initial commit: CargoTrace"
```
Create an empty repo on GitHub, then:
```bash
git remote add origin https://github.com/<your-username>/cargotrace.git
git branch -M main
git push -u origin main
```

### 2. Create the Railway project
1. Go to <https://railway.app> → sign in with GitHub → **New Project**.
2. **Deploy from GitHub repo** → select your `cargotrace` repo.
3. Railway detects the `Dockerfile` in this project automatically
   (confirmed by `railway.json`) and starts building. Let the first build
   fail if it does — you still need the database (next step) before it can
   fully boot.

### 3. Add a MySQL database
1. In the same Railway project, click **+ New** → **Database** → **MySQL**.
2. Railway provisions it and exposes connection variables automatically
   (`MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`).

### 4. Set environment variables on the web service
Open your **web service** (not the database) → **Variables** → add:

| Variable | Value |
|---|---|
| `APP_NAME` | `CargoTrace` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://<your-service>.up.railway.app` (fill in after first deploy, then redeploy) |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `${{MySQL.MYSQLHOST}}` |
| `DB_PORT` | `${{MySQL.MYSQLPORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `DB_USERNAME` | `${{MySQL.MYSQLUSER}}` |
| `DB_PASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `CARGOTRACE_GROUP` | `A` |
| `CARGOTRACE_DELAY_THRESHOLD_HOURS` | `12` |
| `CARGOTRACE_PRIMARY_EXCEPTION` | `CUSTOMS_HOLD` |

`${{MySQL.MYSQLHOST}}`-style values are Railway's **reference variables** —
type `${{` in the value field and it will autocomplete the MySQL service's
variables. Leave `APP_KEY` empty; the container generates one on first boot
(see `docker/entrypoint.sh`) if `php artisan key:generate` output isn't
already set — for a classroom demo that's fine, but if you redeploy often
and want sessions to survive restarts, generate one yourself and paste it:

```bash
php artisan key:generate --show   # run locally, copy the base64:... value
```
then set `APP_KEY` to that value in Railway so it doesn't change on every boot.

### 5. Deploy
Click **Deploy** (or push a new commit — Railway redeploys automatically).
Railway runs `docker/entrypoint.sh`, which migrates the database and seeds
demo data on boot.

### 6. Get your public URL
**Settings** tab on the web service → **Networking** → **Generate Domain**.
You'll get something like `cargotrace-production.up.railway.app`. Put that
back into the `APP_URL` variable and redeploy once so Laravel generates
correct links.

### 7. Verify
Open `https://<your-domain>/login` and sign in with a seeded demo account
(`admin@cargotrace.test` / `password`). Check `https://<your-domain>/up`
returns 200 (Laravel's built-in health check).

**Cost note:** Railway's free trial gives a limited monthly credit, enough
for a small demo app running for the length of a semester project if you
don't leave it under heavy load. If the credit runs out, the UAS deliverable
is still complete — this document and the public URL record are part of the
submission even if the deployment later sleeps/stops.

---

## Option B — Render.com (alternative, also free-tier)

Same Dockerfile works. Differences from Railway:

1. <https://render.com> → **New** → **Web Service** → connect your GitHub repo.
2. Render auto-detects the `Dockerfile`.
3. Add a **PostgreSQL** or external **MySQL** database — Render's free tier
   only includes Postgres, not MySQL. Two options:
   - Easiest: switch `DB_CONNECTION=pgsql` and use Render's free Postgres
     (Eloquent/migrations work unchanged — no MySQL-only migration code was
     used in this project).
   - Or use a free external MySQL (e.g. a free-tier MySQL from
     [Aiven](https://aiven.io) or [Railway](https://railway.app) itself) and
     point `DB_*` at it.
4. Set the same environment variables as the Railway table above (adjusted
   for whichever database you picked).
5. Render's free web services **sleep after inactivity** and wake up on the
   next request (can take ~30s) — mention this to your lecturer if they
   access it after a quiet period.

---

## Option C — Campus/shared hosting (cPanel, e.g. Niagahoster/Hostinger/IDCloudHost)

Use this only if your campus/lecturer specifically requires shared hosting
rather than a public cloud URL. It's more manual and many budget shared
hosts don't give SSH/Composer access — confirm your host has **PHP 8.3+,
SSH access, and Composer** before choosing this path.

1. **Upload code**: via Git (if the host supports it) or zip the project
   (excluding `vendor/`, `node_modules/`, `.env`) and upload via File Manager,
   then extract.
2. **Point the domain's document root at `public/`**, not the project root —
   this is the #1 shared-hosting mistake. In cPanel: *Domains* → set
   **Document Root** to `cargotrace/public`.
3. **SSH in** (Terminal in cPanel, or an SSH client) and run:
   ```bash
   cd ~/cargotrace
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```
4. **Create a MySQL database** via cPanel's *MySQL Databases* tool, note the
   db name/user/password (cPanel usually prefixes them, e.g. `cpuser_cargotrace`),
   and set them in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
5. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.tld`
   in `.env`.
6. Run:
   ```bash
   php artisan migrate --seed --force
   php artisan config:cache
   php artisan route:cache
   ```
7. If the host has no SSH (Composer/artisan unavailable), you generally
   **cannot** run this Laravel API/Sanctum backend there — static-file-only
   hosts (common on free hosts like InfinityFree/000webhost) do not support
   Laravel. In that case, use Option A or B instead.

---

## After deploying (any option)

- Change the seeded demo passwords, or remove `ShipmentSeeder`'s accounts,
  before sharing the URL widely.
- Re-check `APP_DEBUG=false` in production — `true` leaks stack traces.
- If your lecturer needs read-only visibility, share the demo **customer**
  login rather than the admin one.
- Put the live URL and demo credentials in `README.md` (`## Live demo`
  section) before submitting, so it's the first thing a reviewer sees.
