# EthioDeploy deployment

EthioDeploy can build the Laravel application from GitHub and deploy on every push to `main`. No EthioDeploy project has been connected and no deployment has been triggered by this preparation.

## Compatibility audit

The Laravel application is in `laravel-app/`. `composer.json` and the regenerated lock metadata now require PHP `^8.4.1`; the lockfile contains 16 Symfony 8.1 packages requiring PHP `>=8.4.1`. EthioDeploy's [Laravel guide](https://ethiodeploy.com/deploy/laravel) says it chooses the newest supported PHP version (8.2–8.5) allowed by `require.php`, preferring 8.4. The PHP constraint excludes 8.3, the install command has an explicit `PHP_VERSION_ID` guard, and Composer checks the installed locked production dependencies against the actual runtime.

The frontend is Vite 8. `package.json` has a `build` script and `package-lock.json` is present. `vite.config.js` uses the Laravel Vite plugin with `resources/css/app.css` and `resources/js/app.js`; production output is `public/build`. The three CSS images are bundled into the Vite build. EthioDeploy's Laravel pipeline builds PHP applications with PHP-FPM and serves `public/`; a Node server is not needed.

The project has an existing `laravel-app/Dockerfile` for another deployment target. EthioDeploy's [build settings](https://ethiodeploy.com/docs/deploys) use a repository Dockerfile when Builder is set to Auto. To retain Laravel auto-detection, choose **Auto-detect only**, not Auto or Dockerfile. Do not delete or change the existing Dockerfile for this setup.

## EthioDeploy project settings

When approved to connect the project, configure:

| Setting | Value |
| --- | --- |
| GitHub repository | `kaggwetarzanmark/ihunde` (confirmed canonical; not yet connected) |
| Deploy branch | `main` |
| Root directory | `laravel-app` |
| Builder | Auto-detect only |
| Service type | Web Service |
| Web root | EthioDeploy's Laravel default, `public/` |
| Start command | Leave the Laravel default; do not add a Procfile or Node server |

EthioDeploy uses its GitHub App to watch the selected default branch and deploy each push. It performs a health check before switching traffic. The Laravel framework health route is `/up`. The official CLI documentation supports creating a project without starting its first deploy using `ethiodeploy new --no-deploy`; this allows build settings and environment variables to be configured before the first build.

**Repository audit:** the local `origin` is `kaggwetarzanmark/ihunde`. The latest remote `main` commit (`83aa5b2410d550665b56ac41876a4c6f0935f8a9`) matches local `HEAD`. The user confirmed `ihunde` is canonical. The local worktree contains uncommitted source changes and untracked deployment-preparation files, so they are not in the remote commit. Nothing has been staged, committed, or pushed.

**First-build gate:** Create the project without deploying, then configure the builder, install/build commands, and environment variables before triggering the first deploy. Do not use `ethiodeploy env push .env`; set values in the dashboard or use individual `ethiodeploy env set` commands. Do not rely on setting `DB_CONNECTION=mysql` after deployment starts: the documented SQLite startup may create a database and run migrations.

### Build commands

EthioDeploy's [Laravel guide](https://ethiodeploy.com/deploy/laravel) says PHP apps install Composer dependencies and run a `package.json` build script with Node 22. Set the dashboard's custom Install and Build Commands to make the production install and lockfile-based npm install explicit:

**Install command**

```sh
php -r 'if (PHP_VERSION_ID < 80401) { fwrite(STDERR, "PHP 8.4.1+ required; found ".PHP_VERSION.PHP_EOL); exit(1); }' && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader && composer check-platform-reqs --no-dev && npm ci --include=dev && mkdir -p storage/framework/cache/data storage/framework/cache/locks storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
```

**Build command**

```sh
npm run build
```

These commands run from the configured `laravel-app` root. The build log should show PHP 8.4.1 or later, production Composer installation, a passing platform check, `npm ci --include=dev`, and a successful Vite build with assets in `public/build`. npm development dependencies are required only to compile the Vite assets; Laravel serves the compiled assets from `public/build` and does not invoke Node or those development dependencies at runtime. Do not run `composer run setup`; this repository's setup script runs migrations.

These commands override the default install/build commands while leaving PHP stack detection and EthioDeploy's Laravel start command intact. The build log should show each command succeeding.

## Environment variables

Set these in EthioDeploy project settings, not in source files or a committed `.env`. Use the HTTPS URL EthioDeploy assigns to the project for `APP_URL`.

| Variable | Value / handling |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Generate a private Laravel key and set it as a runtime-only encrypted variable. Never commit it. |
| `APP_URL` | `https://<project-slug>.ethiodeploy.app` (replace with the assigned URL) |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |
| `DB_CONNECTION` | `mysql` sentinel only; no MySQL addon and no `DB_URL`/`DATABASE_URL` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `info` |
| `APP_MAINTENANCE_DRIVER` | `file` |
| `FILESYSTEM_DISK` | `local` |
| `TRUSTED_PROXIES` | `*` |

EthioDeploy's Laravel guide says it generates and persists an `APP_KEY` on the first deploy if one is missing. Alternatively, generate a fresh key in a trusted environment without booting Laravel or reading a local `.env`, then enter it directly in EthioDeploy's environment settings as a runtime-only encrypted variable. The existing `bootstrap/app.php` reads `TRUSTED_PROXIES` and trusts forwarded HTTPS scheme and port headers; set `TRUSTED_PROXIES=*` to make generated URLs use HTTPS behind EthioDeploy. Keep `APP_KEY` runtime-only and do not rotate it after launch.

The EthioDeploy Laravel runtime runs Laravel's storage link and config/route/view cache commands on startup. The repository tracks the standard `storage/` and `bootstrap/cache/` directories, including cache locks, sessions, views, and logs. Verify the first build/start logs show no permission errors. Laravel logs should appear in EthioDeploy's Logs view through the `stderr` channel. The free container filesystem is ephemeral; this is suitable for the current site because it has no durable uploads or database-backed data.

## Database and migrations

The current application does not persist bookings or newsletter signups and does not use authentication. Static review found no database queries in its routes, controllers, or application service provider; the default `User` model is unused by the current routes. Three default Laravel migrations exist, but no current feature needs them. Do not provision a database add-on, set `DB_URL`/`DATABASE_URL`, or import a schema for this deployment.

EthioDeploy's [Laravel guide](https://ethiodeploy.com/deploy/laravel) states that its default startup creates a new SQLite file and runs migrations when `DB_CONNECTION` is SQLite. Laravel's `config/database.php` defaults to SQLite if `DB_CONNECTION` is absent. Therefore, with EthioDeploy's default Laravel start command, a non-SQLite setting is required to suppress that platform-specific SQLite initialization. Use `DB_CONNECTION=mysql` as a sentinel only:

- Set `DB_CONNECTION=mysql` in EthioDeploy's environment settings; do not add a MySQL add-on or set `DB_URL`/`DATABASE_URL`.
- Set `SESSION_DRIVER=file`, `CACHE_STORE=file`, and `QUEUE_CONNECTION=sync` so these services do not use database drivers.
- The configured install command uses `composer install`, not `composer run setup` or `composer create-project`. Composer's `setup` and `post-create-project-cmd` scripts contain migrations, but are not run by this install command. EthioDeploy's default startup cache/link commands do not query the database; with the audited routes/providers and file/sync drivers, application boot and `/up` need no database connection.

This sentinel is based on EthioDeploy's published startup description and is only intended to bypass its SQLite auto-migration branch; it is not a request to connect to MySQL. Static review found no database queries in the active routes, controllers, or application service provider. No migration, SQLite initialization, or database connection is expected, but that cannot be confirmed without a live build/start test. Check the build/start logs for migration or connection activity and stop if any appears. No local SQLite file is needed in the GitHub repository. PHP and Composer are unavailable locally, so an actual Artisan boot test could not be run here.

## First deployment and future pushes

1. Review the repository audit above and ensure all approved local changes are present on `kaggwetarzanmark/ihunde` branch `main`. Do not include `.env`, credentials, or database files.
2. With the EthioDeploy CLI installed and authenticated, create the project without deploying: `ethiodeploy new kaggwetarzanmark/ihunde -b main --root-dir laravel-app --no-deploy`. This creates/connects the project but does not start a build.
3. Before the first deploy, set the builder to Auto-detect only, configure the PHP-guarded Composer install command and `npm run build`, and add the environment variables above in the dashboard or individually with `ethiodeploy env set`. Do not upload a local `.env`.
4. Trigger the first deploy only after these settings are in place. Check the build logs for the PHP patch version, Composer platform checks, frontend commands, public assets, and writable runtime directory/cache setup.
5. Confirm the `/up` health check succeeds and the assigned HTTPS URL serves the site. Do not call it live until this verification passes.
6. After setup, each push to `main` in the connected repository automatically deploys. EthioDeploy keeps the previous healthy version serving until the replacement passes its health check; its dashboard supports redeploying an earlier commit.

## Official references

- [EthioDeploy Laravel deployment guide](https://ethiodeploy.com/deploy/laravel)
- [EthioDeploy automatic deploys and builder settings](https://ethiodeploy.com/docs/deploys)
- [EthioDeploy environment variables](https://ethiodeploy.com/docs/env-vars)
- [EthioDeploy getting started](https://ethiodeploy.com/docs/getting-started)
- [EthioDeploy CLI](https://ethiodeploy.com/docs/cli)
