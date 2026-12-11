# Golden Orchard
<img src="logo-badge.webp" alt="Golden Orchard logo" width="110">

A full-featured demo gift shop built with PHP and MySQL — product catalog with categories, search with live suggestions, product quick view, cart, checkout, order tracking, customer accounts, wishlist, reviews, a gift finder, and promo codes. Designed as a realistic small e-commerce site that runs on ordinary shared hosting.

**Live site:** https://goldenorchard.freedev.app/

## Features

- **Shop** — 32 products across 8 categories, with filters, sorting, live search suggestions, and a product Quick View modal
- **Cart and checkout** — session cart, checkout that creates trackable order codes, and an order tracking page
- **Accounts** — customer registration and sign-in, order history ("My Orders"), and a wishlist
- **Reviews** — customer reviews on product pages
- **Gift Finder** — pick an occasion, budget, and category and get a filtered shop link
- **Promo codes** — database-driven promos (for example a holiday discount with a countdown strip)
- **Content pages** — shipping, returns, contact (messages saved to the database), our story, careers, privacy, and terms
- All catalog data (categories, products, promos) is stored in MySQL and rendered by PHP — no framework

## Tech Stack

- PHP (no framework)
- MySQL
- HTML, CSS, JavaScript

## How to Run Locally

1. Install a local PHP + MySQL stack (Laragon, XAMPP, or similar) or use shared hosting with PHP and MySQL.
2. Copy the project files into your web root (for example Laragon's `www` folder, or the `htdocs` folder of your hosting account).
3. Create a MySQL database for the shop.
4. Open `install.php` in your browser once to create the tables and seed the catalog, then remove or rename the installer as instructed on screen.
5. Edit `inc/config.php` and fill in your database settings:
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
6. Set a private signing secret in `inc/smap.php` (the `SSECRET` constant) — any long random string.
7. Open the site in your browser. The shop home page is `index.php`; the catalog is at `shop.php`.

## Notes

- This is a demonstration shop: checkout is for testing and does not process real payments.
- Configuration files in this repository contain placeholder values only — real credentials are never committed.

## Developer

Carl Justine Dagohoy (ZiiJhayy)
