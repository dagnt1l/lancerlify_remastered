# Lancerlify (لانسرلايفي)

Lancerlify is a freelance marketplace where users publish service offers for free, with no commission. Visitors can browse and search offers, and registered users can publish offers, comment on them and report them.

It is written in plain PHP (no framework) with MariaDB/MySQL and Tailwind CSS 4. The interface is in **Arabic** with a right-to-left layout and light and dark themes.

> **Status:** work in progress. Some features are incomplete and there are open security issues (see [Known issues](#known-issues)). Do not deploy it publicly in its current state.

## Table of contents

- [Features](#features)
- [Tech stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Development](#development)
- [Project structure](#project-structure)
- [Routing and URL rewriting](#routing-and-url-rewriting)
- [Pages](#pages)
- [Database](#database)
- [Author](#author)

## Features

Some of these are affected by the problems listed under [Known issues](#known-issues).

**Accounts**
- Registration and login with username or email
- Passwords hashed with bcrypt (`password_hash`)
- Password reset by token (email delivery is not implemented)
- Profile page with avatar, cover image and the user's offers
- Settings: full name, username, email, bio, images and account deletion

**Offers**
- Publish an offer with a name, description, price (SAR), category and optional image
- Browse all offers, search by name or filter by category
- Edit and delete your own offers

**Community**
- Comments on offers, with a badge for the offer's publisher
- Notifications when someone comments on your offer
- Reporting of offers (inappropriate content or fraud)
- Banned accounts are redirected to a "banned" page

**Interface**
- Responsive RTL layout
- Light/dark theme that follows the system preference and remembers your choice

The offer categories are Programming (برمجة), Design (تصميم), Translation (ترجمة), Drawing (رسم) and Video editing (مونتاج). They are defined in `other/arrays.php`.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP (procedural, with two helper classes), `mysqli` |
| Database | MariaDB / MySQL |
| Styling | Tailwind CSS 4 (CLI) |
| Frontend scripts | Vanilla JavaScript |
| Web server | Apache with `mod_rewrite` |
| Formatting | Prettier with the PHP and Tailwind plugins |
| Font | Baloo Bhaijaan 2 (Google Fonts) |

## Requirements

- PHP 8.x with the `mysqli` and `fileinfo` extensions
- MariaDB 10.x or MySQL
- Apache with `mod_rewrite` enabled and `AllowOverride All`
- Node.js and npm (only needed to rebuild the CSS)

XAMPP includes PHP, MariaDB and Apache. The SQL dump was exported from MariaDB 10.11 and PHP 8.5.

## Installation

1. **Copy the project** into your web root and name the folder `lancerlify`:

   ```text
   C:\xampp\htdocs\lancerlify        # Windows (XAMPP)
   /var/www/html/lancerlify          # Linux
   ```

2. **Create the database.** The dump does not create it for you. In phpMyAdmin, create a database named `lancerlify` (collation `utf8mb4_unicode_ci`) and import `lancerlify.sql`. From the command line:

   ```bash
   mysql -u root -p -e "CREATE DATABASE lancerlify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p lancerlify < lancerlify.sql
   ```

3. **Fix two tables.** The dump defines `reports` and `passwords_reset` without an auto-increment primary key, so inserting into them fails with HTTP 500. Run this once:

   ```sql
   ALTER TABLE reports ADD PRIMARY KEY (id), MODIFY id INT(11) NOT NULL AUTO_INCREMENT;
   ALTER TABLE passwords_reset ADD PRIMARY KEY (id), MODIFY id INT(11) NOT NULL AUTO_INCREMENT;
   ```

4. **Set the database credentials** in `src/config/database-connection.php` if yours differ from the defaults.

5. **Make the upload folder writable** by the web server (Linux):

   ```bash
   sudo chown -R www-data:www-data public/uploads
   ```

6. Open <http://localhost/lancerlify/> and create an account.

> PHP's built-in server (`php -S`) does not read `.htaccess`, so the short URLs and access restrictions will not work with it.

## Configuration

| File | Purpose |
|---|---|
| `src/config/database-connection.php` | Database host, user, password and name (default: `localhost`, `root`, empty password, `lancerlify`) |
| `src/config/config.php` | App name, language and text direction. `BASE_URL` is detected from the document root |
| `other/arrays.php` | Offer categories and alert message arrays |
| `other/images-placeholder.php` | Default avatar and cover images |
| `.htaccess` | Routing and access rules. Uncomment the HTTPS block once SSL is set up |

`app_base_url` in `config.php` is not used; `BASE_URL` replaces it.

## Development

Install the dependencies and start Tailwind in watch mode:

```bash
npm install
npm run dev
```

This compiles `src/css/input.css` into `src/css/output.css`. The compiled file is included, so you only need this step when you change styles or add Tailwind classes.

- Theme colors and fonts are defined in `src/css/input.css`.
- Component styles are in `src/css/style.css`.
- Formatting rules are in `.prettierrc.json`. To format a file: `npx prettier --write <file>`.

There are no automated tests.

## Project structure

```text
lancerlify/
├── index.php                 # Home page: hero, features, latest offers and comments
├── .htaccess                 # URL rewriting and access restrictions
├── lancerlify.sql            # Database schema (no sample data)
├── package.json              # Tailwind and Prettier dependencies
├── other/
│   ├── arrays.php            # Alert arrays and offer categories
│   ├── images-placeholder.php
│   └── sessions.php          # Loads the user from the session, handles bans
├── public/
│   ├── images/               # Logos, illustrations, default images
│   └── uploads/              # User uploads (offers, back_imgs, avatars)
└── src/
    ├── Classes/
    │   ├── FieldsCleaner.php # Required and length validation
    │   └── FileCleaner.php   # File type and size checks, uploading
    ├── components/           # Cards, alerts, user dropdown
    ├── config/               # App and database configuration
    ├── css/                  # Tailwind input, custom styles, compiled output
    ├── functions/
    │   ├── sql-queries.php   # getQuery() and postQuery()
    │   └── string-sanitizer.php
    ├── js/                   # Theme, navbar, dropdown, modal, counters
    ├── pages/
    │   ├── auth/             # login, register, logout, password reset
    │   ├── errors/           # not-found, banned
    │   ├── offers/           # list, view, create, edit
    │   ├── user/             # profile, settings, notifications
    │   └── terms-of-use.php
    └── templates/            # header (bootstraps the app) and footer
```

`index.html` is a leftover static mock-up and is blocked by `.htaccess`.

### How a request works

Every page includes `src/templates/header.php`, which starts output buffering and the session, loads the configuration, database connection, helpers and session data, then prints the navigation bar. The page handles its own form submissions, renders its content and includes the footer.

Database access goes through two helpers:

```php
// Read one row ('assoc') or all rows ('all') with a prepared statement
$user = getQuery('SELECT * FROM users WHERE id = ?;', 'assoc', true, (int) $id);

// Write
postQuery('DELETE FROM comments WHERE id = ?;', true, (int) $commentId);
```

## Routing and URL rewriting

`.htaccess` maps short URLs to files in `src/pages`, and works both in a subfolder and at the domain root:

| URL | File |
|---|---|
| `/login` or `/login.php` | `src/pages/auth/login.php` |
| `/offers` | `src/pages/offers/offers.php` |
| `/settings` | `src/pages/user/settings.php` |
| `/terms-of-use` | `src/pages/terms-of-use.php` |

It also returns the 404 page for hidden files, internal folders, sensitive files (including `lancerlify.sql` and `README.md`) and PHP files outside `index.php` and `src/pages`. Other servers such as Nginx need equivalent rules.

## Pages

| Page | Short URL | Access |
|---|---|---|
| Home | `/` | Everyone |
| Offers list and search | `/offers` | Everyone |
| Offer details | `/offer-viewer.php?id={id}` | Everyone |
| User profile | `/profile.php?username={name}` | Everyone |
| Terms of use | `/terms-of-use` | Everyone |
| Register | `/register` | Guests |
| Login | `/login` | Guests |
| Request password reset | `/request-reset-password` | Everyone |
| Set new password | `/new-password.php?token={token}` | Token holder |
| Publish offer | `/share-new-offer` | Signed in |
| Edit offer | `/edit-offer.php?id={id}` | Offer owner |
| Settings | `/settings` | Signed in |
| Notifications | `/notifications` | Signed in |
| Logout | `/logout` | Signed in |

## Database

| Table | Contents | Main columns |
|---|---|---|
| `users` | Accounts | `username`, `email`, `password`, `full_name`, `bio`, `avatar`, `back_img`, `role` |
| `offers` | Published services | `name`, `description`, `price`, `category`, `img`, `publisher`, `shared_at` |
| `comments` | Comments on offers | `content`, `offer`, `commenter`, `commented_at` |
| `notifications` | User notifications | `notification_content`, `user`, `notificated_at` |
| `reports` | Reports | `reason`, `reporter`, `offer`, `comment`, `reported_at` |
| `passwords_reset` | Reset tokens | `email`, `token`, `starts_at`, `expiry` |

Relations (`publisher`, `commenter`, `offer`, `user`) are stored as IDs without foreign key constraints.

There is no admin panel. To ban a user, change the role in the database:

```sql
UPDATE users SET role = 'banned' WHERE username = 'someone';
```

The role is read at login, so it applies the next time the user signs in.

## Author

Made by **Saad Aljuhani (سعد الجهني)** — [@dagnt2l on X](https://x.com/dagnt2l).

`package.json` declares the ISC license, but the repository has no `LICENSE` file.