# Quilon Management Association

Laravel 13 and Tailwind CSS 4 website and CMS for QMA Kollam. The design uses Blade components and Vite.

## Local development

Use PHP 8.5 or a compatible newer PHP 8.x version, Composer 2, and a Node.js version supported by Vite 8. In Laragon, select PHP 8.5 or put its directory first in your PowerShell PATH.

```powershell
$env:Path = 'D:\Laragon\bin\php\php-8.5.13-Win32-vs17-x64;' + $env:Path
php --version
composer install
if (-not (Test-Path -LiteralPath .env)) {
    Copy-Item -LiteralPath .env.example -Destination .env
    php artisan key:generate
}
if (-not (Test-Path -LiteralPath database/database.sqlite)) {
    New-Item -ItemType File -Path database/database.sqlite | Out-Null
}
php artisan migrate
npm.cmd ci
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8017
```

Open http://127.0.0.1:8017/. Keep your existing `.env` if you already have one. Use `npm.cmd run dev` in a second terminal for frontend changes with live reload. Migrate the database before opening the homepage or admin.

Git tracks the application, lockfiles, migrations and published site assets. Each checkout creates its own `.env`, database, dependencies and Vite build. Back up the database and `storage/app/private/qma-cms` separately when transferring an existing CMS installation.

With Laragon's web server, configure the virtual host to serve the `public` directory and use PHP 8.5 or newer.

## Content

- `config/qma.php` contains the public site settings and homepage content.
- `config/qma_committee.php` contains the current and archived committee names and roles.
- `public/media` contains the QMA logo and programme photographs from the existing public site.
- About, Membership, Leadership, Contact, News & Events, Photo Gallery and Downloads use native Laravel routes.
- The Phase 4 catalogues are used once by the CMS migration. Edit banners, events, albums and files in the admin area after migration.
- Phase 7 brings 155 original photographs into the seven CMS albums. The gallery grid lazy-loads WebP thumbnails and the lightbox opens the original file on demand. The migration preserves existing photo selections, ordering, captions and removed photos.
- All 15 published PDFs in the legacy download catalogue have local previews and tracked downloads. The original WordPress asset URLs remain available under `public/wp-content/uploads` for old links and bookmarks.
- Four other programme galleries on the legacy site still need an export of their original files. Their embedded viewers serve image derivatives.

## Contact delivery

With `APP_ENV=local` and `MAIL_MAILER=array` (or `log` in earlier setups), the form validates and simulates delivery in memory. It sends no email and never writes the enquiry body to the application log.

For production, set `MAIL_MAILER=smtp` and configure `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and a verified `MAIL_FROM_ADDRESS`. Set `MAIL_SCHEME=smtps` if your provider uses implicit TLS. The QMA Secretary receives enquiries at the site address in `config/qma.php`. The visitor’s validated address is used as the reply-to address.

## Administration

Run these commands with PHP 8.5 to create the authentication tables and your first administrator.

```powershell
php artisan migrate
php artisan qma:admin
```

Then sign in at http://127.0.0.1:8017/admin/login. The command asks for a name, an email address and a private password. Administrator accounts are created through the terminal, and there is no public registration.

Local development uses SQLite by default. For MySQL, create the QMA database and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` before migrating. On a production HTTPS site, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` and `SESSION_SECURE_COOKIE=true`.

The dashboard reads the same published database records as the public site. The four content modules support drafts, scheduled publication in IST, previews, publishing, and restorable trash. Banners support desktop and mobile images, display order, headline overrides, links, and optional expiry. Posts support Markdown, cover art, programme images, and links to published albums and reports. Albums support bulk photo uploads and ordering. Documents support uploaded PDFs or HTTPS source links.

Featured records appear on the homepage in display order. If a module has no featured records, the homepage uses the module's default order. Existing public slugs are kept when a title changes.

Published banner edits appear on the homepage. Published news, albums and downloads update their public listings and any homepage selections on the next request. Each published item's editor links to its public page or PDF. Drafts, future scheduled items and trashed items stay out of the public listings.

The CMS routes send cache headers for the browser and Hostinger's LiteSpeed server. After deploying these route changes, purge any previously cached pages in hPanel once. Keep the CMS URLs out of forced full-page CDN caching.

Run PHP with GD and WebP support for image uploads. Keep the web server's request limits and PHP upload limits large enough for your file sizes. CMS images, thumbnails and PDFs are saved under `storage/app/private/qma-cms/{item-id}` inside the Laravel application's storage directory. On Hostinger this is under `qma-app/storage`. Laravel creates the upload subdirectories as needed and serves published files through its media routes. Keep this directory writable by PHP and back it up with the database.

## Search indexing and staging

- Keep `QMA_INDEXABLE=false` in local and staging environments. These environments publish a restrictive robots file, mark pages noindex and do not expose the public sitemap. Put private staging environments behind authentication.
- At the approved cutover, set `APP_URL=https://qmakollam.org` and `QMA_INDEXABLE=true`, then rebuild the Laravel configuration cache with `php artisan optimize`. Verify `/robots.txt` and `/sitemap.xml` on the production HTTPS host before submitting the sitemap to Search Console.
- The XML sitemap lists the main pages, historical committee terms, and currently published news and albums. Search and filter results are noindex. Unfiltered pagination has its own canonical URLs.
- Preserve the WordPress page paths, archived news URLs and original `/wp-content/uploads/` paths during cutover. Earlier news URLs redirect to their published articles and the two legacy archive pages redirect to the corresponding pages of the new archive. Verify the redirects after configuring the HTTPS host and any preferred-host redirects.
- Apache uses `public/.htaccess` for static caching and compression when the relevant modules are enabled. Fingerprinted Vite assets use a one-year cache. Media previews use seven days and original media and reports use one day. Apply equivalent static rules if deploying behind Nginx or a CDN. Keep admin pages, contact submissions, CMS media and tracked download responses out of shared caches.
- Test contact delivery on staging with an approved SMTP account and confirm the reply-to address. The local checkout uses simulated mail for testing.
