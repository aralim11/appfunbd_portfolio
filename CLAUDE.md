# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A Laravel 12 (PHP 8.2+) marketing site for AppFunBD / Abdul Alim, served at https://appfunbd.com. It has no database-backed content and no admin panel: every page is server-rendered Blade, and all content lives in PHP arrays inside controllers and views.

## Commands

```bash
composer install                      # PHP dependencies
composer dev                          # artisan serve + queue:listen + vite, run together
php artisan serve                     # just the web server (enough for this site; see note on assets below)
composer test                         # config:clear, then run the Pest suite
php artisan test --filter="returns a successful response"   # run one test by name
php artisan test tests/Feature/ExampleTest.php              # run one test file
vendor/bin/pint                       # format PHP (Laravel Pint)
php artisan sitemap:generate          # rebuild public/sitemap.xml
docker compose up -d --build          # nginx + php-fpm + mysql 8 stack on :8000
```

Tests use Pest and run against in-memory SQLite (see `phpunit.xml`). Locally the project runs under Laragon with MySQL (`.env.example`).

## Architecture

**Routes** ([routes/web.php](routes/web.php)): `/` (AppFunBD agency home), `/portfolio` (personal one-page portfolio), `/services/{slug}`, `/products/{slug}`, plus `POST /contact-send`.

**Content lives in code, not in a database.**
- `ServiceController::catalogue()` and `ProductController::catalogue()` are static methods returning arrays keyed by slug. Each entry holds that page's SEO metadata, features, FAQs and a `related` list of other slugs. To add or remove a service or product page, edit these arrays; the `show()` actions return 404 for unknown slugs.
- These catalogues are also read outside their controllers: [resources/views/welcome.blade.php](resources/views/welcome.blade.php) and the shared footer partial call `ServiceController::all()` and `ProductController::catalogue()` directly in `<?php` blocks, and the `sitemap:generate` command iterates them. Renaming a method or changing an entry's shape affects all of these places.
- `PortfolioController::index()` builds one large `$data` array (bio, nav, skills, projects, experience) that feeds the `frontEnd/portfolio/*` partials. `WelcomeController` returns the view with no data: the home page defines its own project list and JSON-LD at the top of `welcome.blade.php`.

**Two separate visual systems.**
- The agency pages (`welcome`, `services/show`, `products/show`) share `frontEnd/appfunbd/partials/{header,footer}`. Their stylesheet `public/frontEnd/portfolio/css/appfunbd_style.css` is not linked: `partials/agency-styles` inlines it (minified, font URLs made absolute) to avoid a render-blocking request. Edit the CSS file as usual; changes show up without a cache-busting `?v=`.
- The portfolio page (`frontEnd/portfolio/index` plus its section partials) uses a different template.

**Front-end assets** are static vendor files (Bootstrap, jQuery, Swiper, AOS, Font Awesome, and others) committed under `public/frontEnd/portfolio/` and loaded with `asset()`. The Vite/Tailwind setup in `resources/css` and `resources/js` is the unused Laravel default: no view calls `@vite`, so an npm build is not needed to work on pages.

**Images** live in `public/frontEnd/portfolio/image/` with descriptive, keyword-bearing filenames (they are part of the SEO):
- `services/{name}.webp` + `services/{name}.jpg`: each service catalogue entry has `image` (path without extension, e.g. `services/bulk-sms-service-bangladesh`) and `image_alt`. `services/show.blade.php` shows the 1200×630 WebP on the page and uses the JPG for `og:image`/`twitter:image`/schema, because some social crawlers handle WebP poorly. Product entries work the same way with `products/{name}` and `products/show.blade.php`; a page without `image` falls back to `appfunbd-web-development-bangladesh.jpg`.
- Product pages use `Service` schema, not `SoftwareApplication`/`Product`: Google requires `offers` or ratings for those types, and no prices or reviews are published.
- `projects/{name}.webp` (1200px) and `projects/{name}-thumb.webp` (600px): portfolio screenshots. `PortfolioController` sets `thumb_img`/`main_img` to these; `welcome.blade.php` stores the extension-less base in `'img'` and builds the thumb `src` and `srcset` from it.
- When adding an image, resize it to at most 1200px wide and save it as WebP (PHP GD here supports `imagewebp`), give it `width`/`height` and alt text, and use `loading="lazy"` unless it is above the fold. Run `php artisan sitemap:generate` afterwards; service images are listed in the sitemap.

**SEO is hand-maintained per page**: meta tags, Open Graph and JSON-LD are written in each view's head from the catalogue fields (`meta_title`, `meta_description`, `keywords`, `h1`, FAQs). The Google Analytics tag is in `resources/views/partials/google-analytics.blade.php` and is included in every page layout.

**Sitemap**: `public/sitemap.xml` is a committed file produced by the `sitemap:generate` closure command in [routes/console.php](routes/console.php). It derives `lastmod` from the git history and uncommitted changes of each page's source files. After adding a service or product, or changing page content, run it again and commit the result. If you add a new top-level page, add it to that command as well.

**Shared head and error page**: every layout includes `partials/head-icons` (favicon, app icons, `site.webmanifest`) and `partials/google-analytics`; include both in any new page. `errors/404.blade.php` uses the agency header/footer and is `noindex`.

**Canonical URLs on the live host**: production serves from the repository root, so the root `.htaccess` (not only `public/.htaccess`) holds 301 rules: www→non-www, http→https, `/server.php`→`/`, and trailing slash removal. They only match the `appfunbd.com` host, so local hosts are unaffected.

**Contact form**: `POST /contact-send` validates with `ContactSendRequest` and forwards the message to a Discord webhook built from `services.discord.client_id`/`client_secret` (env `DISCORD_CLIENT_ID`, `DISCORD_CLIENT_SECRET`, `DISCORD_ACCESS_KEY`). It does not send email.

## Deployment

Every push to any branch triggers [.github/workflows/laravel.yml](.github/workflows/laravel.yml), which FTP-syncs the repository to the production host. Nothing is built or tested in CI, so a push deploys immediately. `vendor/` is gitignored, so dependency changes must be installed on the server separately. The Docker setup (`Dockerfile`, `docker-compose.yml`, `docker/`) is an alternative local or self-hosted stack and is not part of that deploy path.
