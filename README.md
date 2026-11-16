# Food Craft

A PHP and MySQL food-ordering web application. Sellers list dishes and buyers browse and order them.

Developed by **Imran Khan and Team**.

> **Status:** demo and learning project, provided as-is. See the [Disclaimer](#disclaimer).

---

## Features

- **Buyer and Seller accounts.** Sign up with a profile picture, then log in and out.
- **Home page.** A location (address) search and the six most-viewed dishes.
- **Menu page.** The six most recently added dishes.
- **Dish details.** Price, delivery price, total and delivery time, plus a view counter.
- **Ordering** (logged-in users). Pick a soft drink, a quantity and a delivery address. Choose *Deliver By Food Craft*, which adds the dish's delivery price, or *Deliver By Yourself*.
- **Seller dashboard.** Add, edit and delete dishes with image upload. A search box suggests dish names as you type.
- **Order details.** Sellers see the orders they received; buyers see the orders they placed. Orders can be deleted.
- **Profile settings.** Update your email, password, name, mobile number and profile picture.
- **Optional Google Places address autocomplete.** This works when a Google Maps API key is configured.
- **Contact page.** It embeds a Google Map. The contact form is layout only and isn't connected to a backend.

## Tech stack

- PHP (procedural, `mysqli`)
- MySQL / MariaDB
- Bootstrap 3, jQuery and the frontend libraries listed under [Credits](#credits-and-licensing)
- Google Maps JavaScript API with the Places library (optional)

## Requirements

- A web server with PHP and the `mysqli` extension, for example Apache, or a local stack such as XAMPP, WAMP or Laragon.
- MySQL or MariaDB.
- Optional: a Google Maps JavaScript API key with the Places library enabled.

The project was originally built for PHP 5.6 and MariaDB 10.1. Every PHP file passes `php -l` on PHP 8.3, but the application's runtime behaviour on PHP 8 hasn't been fully tested.

## Installation

1. **Copy the project** into your web server's document root, for example `htdocs/` or `www/`.

2. **Create the local configuration files** from the examples:

   ```bash
   cp inc/db.example.php inc/db.php
   cp inc/config.example.php inc/config.php
   ```

   On Windows (Command Prompt):

   ```bat
   copy inc\db.example.php inc\db.php
   copy inc\config.example.php inc\config.php
   ```

   Both `inc/db.php` and `inc/config.php` are excluded from Git. Never commit them.

3. **Set your database credentials** in `inc/db.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).

4. **Make `uploads/` writable** by the web server. Profile pictures and dish images are saved there.

5. **Set up the database** (see below), then open `http://localhost/<project-folder>/` in your browser.

## Database setup

The application expects a database named **`food_finder`**. To use a different name, change `DB_NAME` in `inc/db.php`.

```sql
CREATE DATABASE food_finder;
```

Import the schema, then (optionally) the demo data:

```bash
mysql -u <db_user> -p food_finder < sql-files/schema.sql
mysql -u <db_user> -p food_finder < sql-files/seed.sql
```

You can also import the two files in that order with phpMyAdmin.

| File | Contents |
|---|---|
| `sql-files/schema.sql` | Table structure only: `users`, `services`, `services_order` |
| `sql-files/seed.sql` | Optional fictional demo data: 4 users, 6 dishes, 2 orders |

**About the demo data:**

- All names, emails (`@example.com`) and phone numbers are fictional.
- **The demo accounts can't log in.** Their password field holds a placeholder rather than a real hash, so the project ships with no known credentials. Create your own Buyer or Seller account with the **Sign up** form.
- To find the demo dishes with the address search, search for `Demo City`.
- The demo dish images are in `uploads/`.

## Configuration

The application doesn't use a `.env` file. Local settings live in two PHP files, each created from a committed example:

| File (local, ignored) | Created from | Purpose |
|---|---|---|
| `inc/db.php` | `inc/db.example.php` | Database connection settings |
| `inc/config.php` | `inc/config.example.php` | `GOOGLE_MAPS_API_KEY` |

**Google Maps key:** leave `GOOGLE_MAPS_API_KEY` empty to run the site without address autocomplete. The Maps script is only loaded when a real key is set. If you use a key, restrict it in Google Cloud Console to your site's addresses (HTTP referrers) and to the Maps JavaScript and Places APIs.

## Screenshots

_Screenshots haven't been added yet._

- _Placeholder: home page_
- _Placeholder: menu page_
- _Placeholder: dish details and order form_
- _Placeholder: seller dashboard (My Services)_
- _Placeholder: order details_

## Project structure

```
.
├── index.php             Home page: address search and popular dishes
├── menu.php              Recently added dishes
├── find_services.php     Address search results
├── detail.php            Dish details and order form
├── contact.php           Contact page with embedded map
├── signup.php / login.php / logout.php
├── profile.php           Profile settings, seller dishes, order details
├── profile_update.php, add_services.php, services_update.php,
│   services_search.php, delete.php, order.php, fetch_search.php, search.php
├── inc/                  Shared head, navbar and footer; example config files
├── css/ js/ fonts/ sass/ Theme and third-party frontend assets
├── images/               Site images
├── uploads/              Uploaded images (only the demo images are tracked)
└── sql-files/            schema.sql, seed.sql
```

## Disclaimer

Food Craft is a demo and learning project. It is provided "as is", without warranty of any kind. It isn't intended for production use: review and harden the code before you deploy it on a public server or use it with real user data. The authors aren't liable for any damage arising from its use.

## Credits and licensing

### Project

Copyright © 2022 Imran Khan and Team. All rights reserved.

There is no open-source licence for this project's own code, so no rights to reuse it are granted. This copyright doesn't cover any of the third-party material listed below.

### Theme

The site's layout, styling and theme scripts (`css/style.css`, `sass/style.scss`, `js/main.js`, `js/magnific-popup-options.js` and the page markup) are based on the **Aesthetic** template by [GetTemplates.co](https://gettemplates.co/). The template credits are kept in the page source and in the footer. The template is the work of GetTemplates.co and isn't covered by this project's copyright.

### Bundled third-party libraries

Each library remains the property of its authors and is used under its own licence. Licence notices inside the bundled files are kept.

| Library | Version | Licence |
|---|---|---|
| jQuery | 2.1.4 | MIT (see jquery.org/license) |
| Bootstrap (JS / CSS) | 3.3.7 / 3.3.5 | MIT |
| bootstrap-sass | 3.3.5 | MIT |
| normalize.css (inside `bootstrap.css`) | 3.0.3 | MIT |
| Glyphicons Halflings (bundled with Bootstrap 3) | 1.009 | © 2014 Jan Kovarik; distributed with Bootstrap |
| Moment.js | 2.15.0 | MIT |
| Bootstrap Datetimepicker | 4.17.42 | MIT |
| Animate.css | 2015 | MIT |
| Waypoints | 4.0.0 | MIT |
| Stellar.js | 0.6.2 | MIT |
| jQuery Easing | 1.3 | BSD |
| Modernizr (custom build) | 2.6.2 | MIT / BSD |
| Respond.js | 1.4.2 | MIT |
| Magnific Popup | 0.9.9 | © 2014 Dmitry Semenov; see the upstream project |
| Owl Carousel 2 | pre-release build | See the upstream project |
| Bootstrap 3 Typeahead | ~4.0 | See the upstream project |
| jQuery countTo | n/a | See the upstream project |
| Icon font generated with IcoMoon (`fonts/icomoon/`) | n/a | See IcoMoon (icomoon.io) |
| Themify Icons (`fonts/themify-icons/`) | n/a | See the upstream project |

### External services

The site loads Google Fonts (Lato, Kaushan Script), an embedded Google Map and, optionally, the Google Maps JavaScript API. These services are subject to Google's terms.

### Images

The food photos, delivery icon and loading spinner in `images/` and `uploads/` are included for demonstration purposes only. They aren't covered by this project's copyright and aren't offered for reuse.
