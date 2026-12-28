# Smart Visitor Management

## Free deployment (Render + PostgreSQL)

The app uses Laravel Sanctum session cookies, so the React app and API are
served from the same domain. The root `Dockerfile` builds the frontend and
packages it with Laravel; `render.yaml` defines the free Render web service.
Use an external PostgreSQL provider (for example, a free Neon project) because
Render's free web service filesystem is not persistent.

1. Create a PostgreSQL database and copy its full connection URL, including
   `sslmode=require` if the provider specifies it.
2. In Render, create a **Blueprint** from this repository's
   `deploy/render-free` branch and deploy the `render.yaml` service. When
   prompted, enter the database URL, an admin email, and a unique strong admin
   password. Render generates `APP_KEY`.
3. Wait for the first deploy and confirm the service health check at `/up`.
   The startup command runs migrations and seeds the administrator; the login
   is created only with the credentials supplied in Render.

The frontend is served by Laravel and uses relative API paths. Locally, run
Laravel at `http://127.0.0.1:8000` and the frontend with `npm run dev` from
`frontend/`; Vite proxies API and Sanctum requests to Laravel.

## Local Neon connection

The Neon CLI writes branch credentials to the ignored `api/.env` file.
`neon env pull` refreshes those values; Laravel uses `DATABASE_URL` when
`DB_URL` is not set. For Render, set the pooled Neon URL as the service's
`DB_URL` environment variable instead.

Free services may sleep when idle and have provider-specific resource and
retention limits. Visitor uploads are stored on the web service's local
filesystem and can be lost when the free instance restarts or is redeployed;
configure durable object storage before relying on photo retention. Keep the
database connection URL and generated app key private; changing `APP_KEY`
invalidates existing sessions.
