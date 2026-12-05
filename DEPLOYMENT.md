# Vercel deployment with FrankenPHP

The root `Dockerfile` builds the Vite assets and serves Laravel with FrankenPHP. Vercel's Container Runtime is currently in beta. The included `vercel.json` selects that runtime.

## Vercel environment variables

Add these in the Vercel project settings for Production and Preview. Keep all credentials in Vercel's encrypted environment variables; never commit them.

| Variable | Value |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_MAINTENANCE_DRIVER` | `file` |
| `APP_KEY` | Generate with `php artisan key:generate --show` |
| `APP_URL` | The production site's canonical HTTPS URL; required for canonical tags and sitemap URLs. If omitted on Vercel, the config falls back to `VERCEL_PROJECT_PRODUCTION_URL`. |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | Neon pooled connection URL (secret; use the `-pooler` endpoint) |
| `DB_ENDPOINT` | Do not set for Vercel; the container uses TLS SNI. This is only for older local clients. |
| `FILESYSTEM_DISK` | `s3` |
| `PUBLIC_DISK_DRIVER` | `s3` |
| `FILEBASE_ACCESS_KEY_ID` | Filebase access key (secret) |
| `FILEBASE_SECRET_ACCESS_KEY` | Filebase secret key (secret) |
| `FILEBASE_REGION` | `auto` |
| `FILEBASE_BUCKET` | Filebase bucket name |
| `FILEBASE_URL` | Optional public/signed URL base |
| `FILEBASE_ENDPOINT` | `https://s3.filebase.io` |
| `FILEBASE_USE_PATH_STYLE_ENDPOINT` | `false` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `cookie` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |

All Filebase settings use the `FILEBASE_*` names, not `AWS_*`: Vercel's Function runtime owns the AWS namespace and may inject, override, or drop it, so those values never reach the container reliably. The container entrypoint validates the credentials and exports them as `AWS_*` for SDK paths that read the environment implicitly. Local `.env` files may keep `AWS_*` names — config falls back to them.

The cookie session driver avoids a database read/write on every request and remains suitable for the admin login because Laravel encrypts and authenticates the session cookie. File-based maintenance checks avoid an additional database cache lookup on every request; Vercel's deployment controls should be used for deployment-wide maintenance because container files are instance-local. The shared cache stays database-backed so changes made by any Vercel instance invalidate the same site-data cache. A shared Redis cache can further reduce cache-hit latency if a Redis service is provisioned and configured.

The current Neon pooler configured in the local environment is in `ap-southeast-1`; `vercel.json` pins the container function to Vercel's Singapore region (`sin1`). Vercel marks production `DB_URL` as a secret that cannot be pulled by the CLI, so verify privately in Project Settings that its hostname is the matching Neon `-pooler` endpoint in `ap-southeast-1`. The application reads `DB_URL` (not `DATABASE_URL` or `DB_HOST`) for its PostgreSQL connection.

Database-backed admin content and enquiries use Neon. Admin uploads use the S3-compatible `public` disk and are stored in Filebase; the database and filesystem defaults point to these remote services instead of local SQLite/storage. The root `swimming_pool_db` SQLite file is an import backup only, excluded from the container, and is not used at runtime.

The configured Filebase bucket may remain private (including on the Free plan). Media links are generated as signed URLs that expire after 24 hours. Existing files in `storage/app/public` map to Filebase keys with the same relative paths; existing `public/uploads` files map to keys prefixed with `uploads/`. Copy those files to Filebase before deployment. `public/uploads` is excluded from the Docker image, and legacy `uploads/...` database paths resolve through Filebase.

Run database migrations once, from a trusted environment with the same `DB_URL` set:

```sh
php artisan migrate --force
```

Do not run migrations at container startup: Vercel can start multiple instances concurrently. The container uses `/tmp` for Laravel's temporary storage; it is not persistent. Do not rely on it for application data.

Admin images are compressed in the browser to at most 1 MB each. Banner videos are limited to 4 MB to keep multipart requests below Vercel's 4.5 MB request-body limit.

## Build and deploy

Build locally with Docker:

```sh
docker build -t swimming-pool .
```

Then connect the GitHub repository to Vercel and deploy, or use the Vercel CLI:

```sh
vercel deploy
vercel deploy --prod
```

The container listens on port 80 by default and respects Vercel's `PORT` environment variable.

The image build creates the route cache and compiles Blade views, which are read from the immutable image at runtime. At container startup, the entrypoint creates only the config cache after Vercel injects runtime environment variables; it is stored under the container's temporary Laravel storage path and is not baked with build-time secrets or stale environment configuration.
