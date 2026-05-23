# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What This Is

**Fantastic Worlds** — a PHP/MySQL sci-fi and horror movie catalog website, originally built as a TAFE assignment. It lists classic sci-fi/horror films and includes a basic storefront, shopping cart, and admin panel.

## Running Locally

Requires a PHP-enabled web server (Apache/Nginx) and MySQL. No build step needed — PHP files are served directly.

```bash
# Start PHP's built-in dev server from the project root
php -S localhost:8080

# Or if running as a subdirectory (matches $SUBDIR config):
# Serve from the parent directory so paths resolve under /fantastic
php -S localhost:8080 -t /path/to/parent
```

**Database setup:** Create a MySQL database named `fantastic` and import the schema. Credentials are configured in `includes/config.php` (defaults: host=localhost, user=root, pass=root, db=fantastic, port=3306).

After standing up the DB, update `$SUBDIR` in `includes/config.php` if the site is not served at `/fantastic`.

## Architecture

### Page Structure

Each top-level page (e.g. `index.php`, `cart.php`, `gallery.php`) follows the same pattern:
1. `include("includes/config.php")` — loads DB credentials and `$SUBDIR`
2. `session_start()`
3. `require("sniffer.php")` — detects browser UA and sets `$prefix` (accesskey hint) and `$fix` (IE CSS fix)
4. Inline HTML with PHP includes for `header.inc.php`, `menu.inc.php`, `footer.inc.php`

### Key Directories

| Path | Purpose |
|------|---------|
| `includes/` | Shared config, DB connection, and page partials (header, menu, footer, login) |
| `shop/` | Movie catalog — `index.php` queries and paginates movies; delegates rendering to `shop.html.php` (list) and `product.html.php` (detail) |
| `shop/insert/` | Admin form + controller for adding new movie records |
| `admin/` | Session-protected admin panel; checks `$_SESSION['authorised']` and `$_SESSION['user']` |
| `contact/` | Contact form with JS validation (`validate.js`) |
| `gallery/` | Lightbox-based photo gallery using Prototype/Scriptaculous |
| `errors/` | Custom 404 and 403 pages (wired in `.htaccess`) |
| `resource/css/` | Global styles plus per-feature sheets (cart, product, menu, etc.) |
| `sniffer.php` | UA detection; sets `$prefix` and conditionally injects IE5/6/7 CSS fix links |
| `xml/` | XML/XSL content (separate from the main PHP pages) |

### Database Schema (movies table relationships)

`movies` is the central table, joined to normalised lookup tables:

```
movies → ratings, regions, aspects, presentations, formats, encodings, audio, distributors, aka
```

The shop queries (`shop/index.php`) `INNER JOIN` all of these to fetch full movie detail. `MovieID` is the primary key used in `?ProductId=` URLs.

### Authentication

- **Frontend:** `$_SESSION['authorised']` + `$_SESSION['customer']` (checked in `cart.php`)
- **Admin:** `$_SESSION['authorised']` + `$_SESSION['user']` (checked in `admin/index.php`)
- Login form posts to a `members2.php` script (currently references old hostnames)

## Known Issues to Be Aware Of

- **Mixed DB APIs:** `shop/` uses `mysqli_*`; `cart.php` uses the deprecated `mysql_*` extension. New code should use `mysqli_*` (or PDO).
- **SQL injection:** Several queries concatenate `$_GET` values directly (e.g. `shop/index.php` `ProductId`, `shop/insert/insertController.php`). Parameterise before any production use.
- **Hardcoded URLs:** Many includes and redirects reference old domains (`fantastic-worlds.co.cc`, `treilly.hobby-site.com`, `localhost:8080`). The `$SUBDIR` variable in `includes/config.php` is meant to centralise this but is not consistently used.
- **Absolute include URLs:** `includes/db.inc.php` and a few pages build include paths from `$_SERVER['HTTP_HOST']`; PHP's `allow_url_include` must be on for these to work (it is off by default in modern PHP).
