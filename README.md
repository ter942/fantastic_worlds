# Fantastic Worlds

> ## ⚠️ DO NOT RUN THIS CODE ⚠️
>
> **This repository is for archival purposes only.**
>
> This codebase contains:
> - **Critical security vulnerabilities** — raw `$_GET` values concatenated directly into SQL queries (SQL injection), no input sanitisation, no CSRF protection
> - **Obsolete and removed PHP functions** — relies on the `mysql_*` extension, which was deprecated in PHP 5.5 and **removed entirely in PHP 7.0**; this code will not run on any supported version of PHP
> - **Spaghetti code** — mixed DB APIs (`mysql_*` and `mysqli_*` used in the same project), hardcoded credentials, hardcoded URLs to dead domains, and `allow_url_include` required to be enabled (a known security risk)
>
> **Do not deploy this to any server, public or private.** It exists solely as a historical record of a student TAFE assignment.

---

A PHP/MySQL website cataloguing classic sci-fi and horror films from the 1950s–80s, originally built as a TAFE assignment. The site lets visitors browse a movie catalogue, view individual film details, and (in theory) add items to a shopping cart.

## Features

- **Movie catalogue** — paginated listing with title, year, rating, and blurb; individual product pages with full details (format, region, aspect ratio, audio, distributor, etc.)
- **Shopping cart** — session-based cart stored in MySQL
- **Admin panel** — password-protected area to add new movie records
- **Contact form** — with client-side validation
- **Photo gallery** — Lightbox-based gallery using Prototype/Scriptaculous
- **Browser sniffing** — applies IE 5/6/7 CSS fixes and sets correct accesskey prefixes per browser

## Requirements

- PHP 5.x (uses deprecated `mysql_*` functions in some files; see note below)
- MySQL 5.x
- A web server with `mod_rewrite` or equivalent (for custom 404/403 error pages)

## Setup

1. **Create the database**

   ```sql
   CREATE DATABASE fantastic CHARACTER SET utf8;
   ```

   Import your schema and data into the `fantastic` database.

2. **Configure the connection**

   Edit `includes/config.php`:

   ```php
   $MYSQL_HOST = "localhost";
   $MYSQL_BASE = "fantastic";
   $MYSQL_PORT = "3306";
   $MYSQL_USER = "your_user";
   $MYSQL_PASS = "your_password";

   $SUBDIR = "/fantastic"; // URL path prefix; set to "" if served from root
   ```

3. **Serve the project**

   Place the project under your web server's document root, or use PHP's built-in server from the parent directory:

   ```bash
   php -S localhost:8080
   # Site available at http://localhost:8080/fantastic/
   ```

4. **Verify `.htaccess` is active**

   The custom error pages (`errors/404.php`, `errors/403.php`) and directory listing protection (`Options -Indexes`) require `.htaccess` support to be enabled in your server config.

## Project Status

This is a hobby/learning project and is not production-ready. Known limitations:

- Some pages use the deprecated `mysql_*` extension; others use `mysqli_*` — they are not interchangeable
- Several queries concatenate `$_GET` values directly into SQL (SQL injection risk)
- Hardcoded URLs reference old hostnames (`fantastic-worlds.co.cc`, `localhost:8080`) in a few places; update these or rely on the `$SUBDIR` variable in `includes/config.php`
- The search box and some login flows are not fully implemented
- Universal Analytics (`UA-19919597-1`) in `includes/analyticstracking.php` is deprecated (Google sunset UA in July 2023)
