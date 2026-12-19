# theologicos — Personal Portfolio CMS

A complete personal portfolio and content management system written in **native PHP 8.2+** (no framework, no Composer dependencies), using **PDO** with **MySQL/MariaDB**, a small custom MVC core, server-rendered Markdown, and vanilla JavaScript.

The public site follows a Quartz-style documentation layout inspired by [theonary.vercel.app](https://theonary.vercel.app/): a three-column explorer interface, restrained typography, subtle borders, warm light and dark themes, full-site search, table of contents, backlinks, and reading mode. The admin panel provides session authentication and CRUD for every content type.

---

## Features

### Public site

- **Home** — introduction, featured projects, recent writing, experience snapshot, and skills toolbox.
- **About** — biography, interests, privacy note, and contact link.
- **Custom pages** — e.g. `Colophon`, managed under Pages.
- **Projects** — listing with featured project, category/tag filters, detail pages with stack, repository/live links, cover image, Markdown case notes, gallery, related projects, and tags.
- **Experience** — timeline with responsibilities, selected contributions, and related links.
- **Education** — timeline entry with privacy-preserving institution fields.
- **Skills** — grouped by category without proficiency ratings.
- **Writing** — article listing with topic/tag filters, detail pages with reading time, TOC, tags, and related articles.
- **Tags & categories** — index and filtered archive pages.
- **Contact** — read-only page rendering editable Markdown plus active social links (no fake email or form).
- **Search** — debounced search API across published pages, projects, articles, experience, education, and skills; modal with keyboard navigation and `Ctrl/Cmd+K`.
- **Explorer navigation** — left sidebar directory-style navigation with collapsible sections, mobile drawer, breadcrumbs, and footer.
- **Right sidebar** — table of contents with scrollspy, related content, and backlinks.
- **Dark / light mode**, **reader mode**, back-to-top, and responsive mobile layout.
- **Error pages** — custom 404, 419 (expired CSRF token), and 500 pages, with JSON responses for `/api/` routes.
- **JSON API** — basic `/api/v1` endpoints for projects and articles (public reads, token-protected article creation) with an importable Postman collection.

### Admin panel (`/admin`)

- Session authentication with password hashing, CSRF protection, login throttling, and safe redirects.
- Dashboard with content counts and recent updates.
- CRUD for:
  - Pages (including protected built-in `home` and `about` pages)
  - Projects (cover image, gallery, technologies, category, tags, repository/live URLs, featured, draft/published)
  - Articles / Writing (Markdown editor, cover image, category, tags, featured, draft/published)
  - Experience (Markdown fields, dates, current flag, related links)
  - Education
  - Skills
  - Categories (`general`, `project`, `article`)
  - Tags
  - Social links
  - Users & roles (`admin`, `editor`)
  - Media library (multi-image upload, alt text editing, copy URL, usage-safe delete)
  - Site settings (identity, footer, contact page Markdown)
  - Profile (name, email, password change)
- **Markdown editor** with write/preview tabs, formatting toolbar, server-side preview, and TOC/reading-time response.
- **Draft preview**: signed-in editors can preview unpublished pages, projects, and articles via `?preview=1`; the same URL returns 404 to guests.
- **Safe Markdown**: raw HTML is escaped; headings get anchors and TOC entries.
- Delete confirmations on destructive actions.
- Guards: cannot delete your own account, cannot delete/demote the last administrator.

---

## Requirements

- PHP **8.2+**
  - Extensions: `pdo_mysql`, `mbstring`, `fileinfo` (plus standard `session`, `json`, `openssl`; `posix` is optional for hidden CLI password prompts)
- MySQL 8+ or MariaDB 10.4+
- Web server: Apache with `mod_rewrite` and `AllowOverride`, Nginx, or PHP's built-in server
- Write access for the web server to:
  - `storage/logs/`
  - `storage/sessions/`
  - `storage/cache/`
  - `public/uploads/`

No Composer or Node build step is required. Fonts (EB Garamond and JetBrains Mono), CSS, and JavaScript are served locally from `public/assets`.

---

## Installation

### 1. Configure environment

Copy `.env.example` to `.env` and edit values:

```bash
cp .env.example .env
```

```dotenv
APP_NAME="theologicos"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Manila

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_cms
DB_USERNAME=portfolio_user
DB_PASSWORD=change-me

SESSION_NAME=portfolio_session
SESSION_LIFETIME=7200
SESSION_SECURE=false

UPLOAD_MAX_SIZE=5242880

# Initial administrator (used by database/seeds/seed.php)
ADMIN_NAME="Theodore V. Adanza"
ADMIN_EMAIL=admin@theologicos.local
ADMIN_PASSWORD=change-this-password

# Optional editor account (leave blank to skip)
SEED_EDITOR_NAME=
SEED_EDITOR_EMAIL=
SEED_EDITOR_PASSWORD=
```

Notes:

- `.env` is gitignored — never commit it.
- Set `APP_ENV=production` and `APP_DEBUG=false` on a live site.
- Set `SESSION_SECURE=true` when served over HTTPS.
- Set `APP_URL` to the public base URL, without a trailing slash.
- Choose a strong `ADMIN_PASSWORD` (minimum 8 characters; the seed script requires it).

### 2. Create the database and import the schema

```bash
mysql -u root -p -e "CREATE DATABASE portfolio_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p portfolio_cms < database/migrations/001_create_schema.sql
```

Grant a dedicated database user access if desired, and match the credentials in `.env`.

### 3. Seed initial content

Two options are provided — use either one.

**Option A — import SQL (no PHP CLI required, works with phpMyAdmin):**

```bash
mysql -u root -p portfolio_cms < database/seeds/seed.sql
```

Or upload `database/seeds/seed.sql` through phpMyAdmin → **Import** (after importing the schema). This inserts all seeded content and an initial administrator:

- Email: `admin@theologicos.local`
- Password: `ChangeMe-admin-2026!`

**Change this password immediately after signing in** (Admin → Profile), or edit the password hash in `database/seeds/seed.sql` before importing. Generate a replacement hash with:

```bash
php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT), PHP_EOL;"
```

The SQL seed is generated from the same data as `database/seeds/seed.php`. It clears and repopulates the content tables, preserves the `media` library and existing users, and upserts the administrator by email.

**Option B — run the PHP seed script (reads `ADMIN_*` from `.env`):**

```bash
php database/seeds/seed.php
```

The seed script:

- cleanly reseeds content tables (`pages`, `projects`, `articles`, `experiences`, `education`, `skills`, `categories`, `tags`, `content_tags`, `social_links`, `settings`),
- preserves the `media` library and any additional users,
- upserts the administrator account from `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`,
- optionally creates an editor account when `SEED_EDITOR_*` variables are supplied.

Seeded content is based on the owner's public references from Theonary and Interngarden: projects (`doctrack`, `theonary`, `theonary Daily Time Record`, `theologicos Unified Data System`, `unknown-tracker`, `Kotlin Calculator`, `interngarden`), experience at DTI Regional Office IX, education, skills, writing, tags, categories, social links, and site settings. Private details (education institution/dates, former supervisor, personal email) are intentionally left empty.

Re-running either seed restores the initial content and resets the seeded admin password (from `.env` for Option B; to the default password for Option A).

### 4. Start locally

Using PHP's built-in server:

```bash
php -S localhost:8000 -t public public/router.php
```

Then open:

- Public site: <http://localhost:8000/>
- Admin panel: <http://localhost:8000/admin/login>

Sign in with the `ADMIN_EMAIL` and `ADMIN_PASSWORD` from `.env` (or, if you used `seed.sql`, with `admin@theologicos.local` / `ChangeMe-admin-2026!`).

If you need to recover access later, reset a password from the CLI:

```bash
php database/reset-password.php user@example.com
# or pass it directly / via env:
php database/reset-password.php user@example.com 'new-strong-password'
NEW_PASSWORD='new-strong-password' php database/reset-password.php user@example.com
```

---

## Production deployment

### Apache

- Point the virtual host `DocumentRoot` to the `public/` directory.
- Ensure `AllowOverride All` is enabled so `public/.htaccess` rewrites requests to `public/index.php` and sets security headers.
- `public/uploads/.htaccess` disables script execution and directory listing in the uploads directory.

Example virtual host:

```apache
<VirtualHost *:80>
    ServerName example.com
    DocumentRoot /path/to/cms/public

    <Directory /path/to/cms/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/portfolio-error.log
    CustomLog ${APACHE_LOG_DIR}/portfolio-access.log combined
</VirtualHost>
```

### Nginx

Serve `public/` as root and route non-file requests to `public/index.php`:

```nginx
server {
    listen 80;
    server_name example.com;
    root /path/to/cms/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }

    # Uploaded images are static only; never execute scripts there.
    location ^~ /uploads/ {
        location ~ \.(php|phtml|phar|pl|py|sh|cgi)$ { deny all; }
        try_files $uri =404;
    }

    location ~ /\. { deny all; }
}
```

### Shared hosting / InfinityFree

InfinityFree forces the web root to be `htdocs/` and does not allow files outside it, so the repository ships with a root `index.php` and `.htaccess` for that layout.

1. Upload the **whole project** into `htdocs/`, keeping the structure: `index.php`, `.htaccess`, `app/`, `config/`, `public/`, `routes/`, `database/`, `storage/`, `docs/`. Do not upload `.git/`.
2. Create a MySQL database in the InfinityFree control panel.
3. Import `database/migrations/001_create_schema.sql`, then `database/seeds/seed.sql` via phpMyAdmin.
4. Create `htdocs/.env`:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-site.infinityfreeapp.com
   APP_TIMEZONE=Asia/Manila
   SESSION_SECURE=true

   DB_HOST=sqlXXX.infinityfree.com
   DB_PORT=3306
   DB_DATABASE=if0_XXXXXXX_portfolio
   DB_USERNAME=if0_XXXXXXX
   DB_PASSWORD=your-database-password

   API_TOKEN=your-long-random-token
   ```

5. Make sure `storage/logs/`, `storage/sessions/`, `storage/cache/` and `public/uploads/` are writable (`chmod -R 775 storage public/uploads` if your host allows it).
6. Visit `https://your-site.infinityfreeapp.com/` and sign in at `/admin/login`.

How it works: the root `.htaccess` routes application URLs to `/index.php`, rewrites `/assets/*` and `/uploads/*` to `public/`, and returns `403` for `app/`, `config/`, `database/`, `docs/`, `routes/`, `storage/`, `.env`, and `README.md`. `index.php` boots `public/index.php` and also streams static files from `public/` as a fallback if rewrites are unavailable. Do not delete the root `.htaccess` or `index.php`.

### Permissions

Ensure the web server user can write to `storage/` and `public/uploads/`:

```bash
chmod -R 775 storage public/uploads
```

Never expose `.env`, `app/`, `config/`, `database/`, or `routes/` through the web server. On normal Apache/Nginx deployments the document root must be `public/`; on InfinityFree the root `.htaccess` rules provide the protection.

---

## Project structure

```text
index.php                Shared-hosting front controller (InfinityFree htdocs root)
.htaccess                Shared-hosting rewrite/deny rules
app/
  bootstrap.php          Autoloader, .env loading, helper loading, app boot
  Controllers/
    Front/               Public page, project, writing, tag, contact, search controllers
    Admin/               Auth, dashboard, CRUD, media, settings, profile, preview
    Api/                 Token-protected JSON API (v1)
  Core/                  Router, Request, Response, Database, Auth, Session, CSRF, View, Validator, Env, Config, Flash
  Middleware/            AuthMiddleware, GuestMiddleware
  Models/                Users, pages, projects, articles, experiences, education, skills, categories, tags, media, links, settings
  Services/              Markdown, NavigationService, SearchService, UploadService
  Support/helpers.php    Escaping, URL, date, Markdown, excerpt, media, preview helpers
  Views/
    layouts/             Public, admin, and auth layouts
    public/              Public pages and error templates
    admin/               Admin CRUD views and editor/tag partials
config/config.php        Maps .env values into app, database, session, upload, API config
database/
  migrations/001_create_schema.sql
  seeds/seed.php
  seeds/seed.sql         Portable SQL content seed (phpMyAdmin-friendly)
  reset-password.php     CLI password reset
docs/postman/            Importable Postman collection for API v1
public/
  index.php              Front controller
  router.php             Built-in server router
  .htaccess              Apache rewrite/security headers
  assets/css, assets/js, assets/fonts
  uploads/               Uploaded images (script execution disabled)
routes/web.php           Public, API, auth, and admin routes
storage/                 Logs, sessions, cache
```

---

## Database schema

Tables in `database/migrations/001_create_schema.sql`:

- `users` — admin/editor accounts with hashed passwords
- `pages` — Markdown pages with publishing metadata
- `projects` — project case notes, stack, links, cover/gallery, category, tags
- `experiences` — organization, role, dates, Markdown sections, related links
- `education` — degree, field, optional institution/location/dates, Markdown sections
- `skills` — name, category, description, ordering
- `articles` — writing entries with summary, Markdown content, cover, category, tags
- `categories` — typed `general`, `project`, or `article`
- `tags` and `content_tags` — many-to-many tagging for projects, articles, and pages
- `media` — uploaded image metadata and paths
- `social_links` — active contact/identity links
- `settings` — site identity, footer, and contact intro copy

---

## Markdown support

The dependency-free renderer in `app/Services/Markdown.php` supports:

- headings with auto-generated anchors and TOC entries (`##` and `###`),
- paragraphs, bold, italic, strikethrough, inline code,
- fenced code blocks with language labels,
- ordered/unordered lists and nested lists,
- blockquotes,
- links and images (URLs sanitized against unsafe schemes),
- tables,
- horizontal rules.

Raw HTML in content is always escaped. Content is rendered server-side for public pages and previews.

---

## API (Postman)

A small JSON API lives under `/api/v1`. Reads are public and only return **published** content; the write endpoint requires a bearer token.

### Configure the token

Add a long random value to `.env`:

```dotenv
API_TOKEN=your-long-random-token
```

Generate one with:

```bash
php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
```

Write requests must send it either as `Authorization: Bearer <token>` or `X-API-Key: <token>`. If `API_TOKEN` is empty, writes return `503`; a missing or wrong token returns `401`.

### Endpoints

| Method | Path | Auth | Description |
|---|---|---|---|
| `GET` | `/api/v1/health` | Public | Status check |
| `GET` | `/api/v1/projects` | Public | List published projects (`limit`, `category`, `tag`) |
| `GET` | `/api/v1/projects/{slug}` | Public | Project with Markdown + rendered HTML |
| `GET` | `/api/v1/articles` | Public | List published articles (`limit`, `category`, `tag`) |
| `GET` | `/api/v1/articles/{slug}` | Public | Article with Markdown, HTML, and TOC |
| `POST` | `/api/v1/articles` | Token | Create an article (draft by default) |

### Examples

```bash
curl "http://localhost:8000/api/v1/projects?limit=5"

curl -X POST "http://localhost:8000/api/v1/articles" \
  -H "Authorization: Bearer $API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "API test note",
    "summary": "Created from curl.",
    "content": "## Hello\n\nWritten through the API.",
    "tags": ["notes", "api"],
    "publish_status": "draft"
  }'
```

`POST /api/v1/articles` accepts `title`, `content` (required), and optional `summary`, `slug`, `category_id`, `tags` (array of names), `published_at`, and `publish_status` (`draft` or `published`). It accepts JSON or form-encoded bodies. Validation failures return `422` with an `errors` object.

### Postman

Import `docs/postman/theologicos-api.postman_collection.json`, then set the collection variables:

- `base_url` — e.g. `http://localhost:8000`
- `api_token` — the `API_TOKEN` value from `.env`

The collection includes health, project list/detail, article list/detail, and a create-draft request.

---

## Security notes

- All state-changing requests require a valid CSRF token (`419` on failure, with a friendly error page or JSON response).
- Output is escaped through the `e()` helper; Markdown raw HTML is escaped.
- Database access uses PDO prepared statements.
- Passwords use `password_hash()` / `password_verify()` with rehash checks; session ID and CSRF token regenerate on login.
- Login failures are throttled in the session.
- Uploads are restricted by size, detected with `finfo` and validated with `getimagesize()`, stored under randomized filenames in `uploads/YYYY/MM/`, and protected from script execution by `.htaccess` (and Nginx config guidance above).
- Deleting a media item is blocked while it is referenced by project cover/gallery, article cover/content, page content, or settings.
- Unpublished content is hidden from the public site; signed-in preview requires authentication.
- The last administrator cannot be demoted or deleted, and users cannot delete their own account.

---

## License / content note

Source code is provided for this personal portfolio. Initial content is drawn from Theodore V. Adanza's Theonary notes and Interngarden internship journal, with private details omitted or left empty.
