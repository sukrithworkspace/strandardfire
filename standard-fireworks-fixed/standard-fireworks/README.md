# STANDARD FIREWORKS — Premium Fireworks Storefront

> **Light Up Your Happiness**

A complete fireworks website built with **PHP 8**, **MySQL** and hand-written **HTML5 / CSS3 / vanilla JavaScript**. It combines a premium storefront, the full **2026 catalogue (187 items)**, a **purchase-request flow** with cart and checkout, a rule-based **Best Friend budget assistant**, and a secure admin panel for products, categories, gallery, enquiries and purchase requests.

There is **no online payment**. A customer builds a cart, sends a purchase request with delivery details, and the store confirms stock, price and delivery by phone or WhatsApp. Nothing is charged on the site.

---

## 1. What's included

### Storefront
| Page | File | Highlights |
|---|---|---|
| Home | `index.php` | Animated hero, splash intro, trust strip, 8 collections, featured products, gallery preview, safety CTA |
| About Us | `about.php` | Brand story, values, ISO 9001 credentials, store details |
| Shop / Catalogue | `shop.php` | Live search, category filters, sorting, load-more, quick-view modal, quick add to cart |
| Categories | `categories.php` | All 8 collections with artwork and item counts |
| Category detail | `category.php` | Filtered product grid for one collection |
| Product detail | `product.php` | Large artwork, Tamil + English names, pack size, MRP, quantity stepper, Add to cart, Buy now |
| Cart | `cart.php` | Quantity controls, line totals, order summary, saved in the session |
| Checkout | `checkout.php` | Validated delivery form, order summary, creates a purchase request |
| Confirmation | `order-success.php` | Reference number, item list, delivery details, WhatsApp summary |
| Gallery | `gallery.php` | Filter chips and a full-screen lightbox |
| Safety | `safety.php` | Do / Don't guidance, distance table, storage & disposal advice, FAQ accordion |
| Contact | `contact.php` | Validated enquiry form saved to MySQL, contact cards, Google Maps embed, WhatsApp fallback |
| 404 | `404.php` | Branded not-found page |

### Purchase request flow
1. **Add to cart** from a product page, a product card, a quick-view modal or a Best Friend recommendation.
2. The cart lives in the PHP session (`$_SESSION['cart']`) — no account needed.
3. **Checkout** collects name, phone, optional email, address, city, PIN, preferred date and notes.
4. The request is stored in `orders` + `order_items` with a reference such as `SF26-A1B2C3`.
5. The customer sees a confirmation page with a **WhatsApp button** that pre-fills the whole order.
6. The admin confirms stock and payment offline, then moves the request through its statuses.

### Best Friend — budget assistant
A chat panel on every storefront page that helps a customer plan a purchase.

- Understands budgets such as `₹3,000`, `2k`, `under 1500`, `budget 5000`, `1 lakh`.
- Detects occasions: kids, wedding, festival, birthday, gift, celebration.
- Detects collections: sparklers, flower pots, ground chakkars, fountains, rockets, aerial shots, gift boxes, fancy novelties.
- Builds a varied basket that fits the budget (hero item + fillers), never exceeding it.
- Answers FAQs: delivery, payment, discounts, bulk orders, safety, store hours, address, phone/email, stock, order status.
- Product results include an **Add** button that puts the item straight into the cart.
- Runs entirely on the server with PHP — **no external AI service or API key required**.

### Admin panel (`/admin`)
- Secure sign-in with bcrypt, CSRF tokens, session regeneration and login throttling.
- Dashboard with catalogue, gallery, unread-message and purchase-request statistics.
- **Purchase requests** list with search, status filter, detail view, internal notes, status workflow and delete.
- Full product CRUD (add, edit, delete, visibility, featured flag, image upload, sort order).
- Category management with product-in-use protection.
- Gallery upload / visibility / delete.
- Message inbox with read state, reply-by-email and reply-on-WhatsApp links.
- Site settings for brand, homepage hero, contact details, social links, map and admin password.

### Catalogue data
- **187 unique products** transcribed from the printed 2026 Standard Fireworks price list.
- **8 categories**: Sparklers, Flower Pots, Ground Chakkars, Fountains, Rockets, Aerial Shots, Gift Boxes, Fancy Novelties.
- English + Tamil item names, pack sizes and printed MRP (₹).
- All prices are labelled **indicative MRP** from the printed list.

### Artwork
All imagery is original vector artwork generated in the brand palette:
- `assets/images/hero.svg` — night-sky hero
- `assets/images/about.svg` — sparkler bundle scene
- `assets/images/categories/*.svg` — one scene per collection
- `assets/images/gallery/*.svg` — eight gallery pieces
- `assets/images/favicon.svg` — brand mark
- `assets/images/og-cover.png` — 1200 × 630 social sharing card

---

## 2. Requirements

- **PHP 8.1 or newer** (tested on PHP 8.5) with `pdo_mysql`, `fileinfo`, `mbstring`
- **MySQL 5.7+ / MariaDB 10.4+**
- **Apache** with `mod_rewrite` (XAMPP) or PHP's built-in server
- A modern browser
- Node.js **only** if you want to regenerate the artwork (the site itself does not need Node)

No Composer packages, npm packages or CDN frameworks are required. Google Fonts is the only external resource.

---

## 3. Quick start with XAMPP

### Step 1 — Copy the project
Copy the whole `standard-fireworks` folder into your XAMPP web root:

```
C:\xampp\htdocs\standard-fireworks
```

### Step 2 — Start Apache and MySQL
Open the **XAMPP Control Panel** and press **Start** next to Apache and MySQL.

### Step 3 — Import the database
**Option A — phpMyAdmin (easiest)**

1. Open <http://localhost/phpmyadmin>
2. Click **Import** in the top bar.
3. Choose `database/standard_fireworks.sql`.
4. Leave the defaults and press **Go**.

The SQL file creates the `standard_fireworks` database, all eight tables, 8 categories, 187 products, 8 gallery entries, site settings, the admin account and the empty order tables.

**Option B — command line**

```bat
cd C:\xampp\htdocs\standard-fireworks
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\standard_fireworks.sql
```

> **Upgrading an existing copy:** import `database/upgrade-orders.sql` instead. It adds the `orders` and `order_items` tables without touching the catalogue.

> **Note for this working copy:** another application on this machine keeps resetting the shared `standard_fireworks` database, so `includes/config.local.php` points this installation at a separate database named **`standard_fireworks_site`**. Import the dump into that name (or change `DB_NAME` in `includes/config.local.php`) to see the same catalogue. Delete the override file if you do not need it.

### Step 4 — Check the database settings
The defaults match a stock XAMPP installation:

| Setting | Value |
|---|---|
| Host | `127.0.0.1` |
| Database | `standard_fireworks` |
| User | `root` |
| Password | *(empty)* |

If your setup differs, copy `includes/config.local.example.php` to `includes/config.local.php` and edit it. That file is loaded automatically and keeps your credentials out of the main config.

### Step 5 — Open the site

```
http://localhost/standard-fireworks/
```

### Step 6 — Sign in to the admin panel

```
http://localhost/standard-fireworks/admin/
```

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `Admin@2026` |

> **Important:** change this password immediately in **Admin → Site Settings → Change admin password**.

---

## 4. Running without Apache (PHP built-in server)

From the project folder:

```bat
C:\xampp\php\php.exe -S 127.0.0.1:8080 -t .
```

Then open <http://127.0.0.1:8080>. `BASE_URL` is detected automatically, so the site works both at the domain root and inside a sub-folder.

---

## 5. Opening the project in VS Code

1. **File → Open Folder…** and select `standard-fireworks`.
2. Recommended extensions: **PHP Intelephense**, **PHP Debug**, **EditorConfig**.
3. For live preview, keep XAMPP running and use the URL above. Do not open the `.php` files directly from disk — they need PHP.
4. All code is commented and grouped with section banners so you can trace each feature.

Useful checks while developing:

```bat
:: Syntax-check every PHP file
for /r %f in (*.php) do @C:\xampp\php\php.exe -l "%f"
```

```bat
:: Regenerate the vector artwork and social card (optional)
node tools\generate-art.mjs
node tools\generate-og.mjs
```

---

## 6. Folder structure

```
standard-fireworks/
├── index.php                 Home + splash
├── about.php                 About Us
├── shop.php                  Catalogue with live search
├── categories.php            All collections
├── category.php              Single collection
├── product.php               Single product + add to cart
├── cart.php                  Cart
├── checkout.php              Purchase-request form
├── order-success.php         Confirmation + WhatsApp summary
├── gallery.php               Gallery + lightbox
├── safety.php                Safety guide
├── contact.php               Contact form + map
├── 404.php                   Not found
├── robots.txt
├── sitemap.xml
├── .htaccess                 Rewrite, caching, security headers
│
├── api/
│   ├── products.php          JSON list (search, filter, sort, paging)
│   ├── product.php           JSON single product (quick view)
│   ├── cart.php              JSON cart (add / update / remove / clear)
│   └── assistant.php         Best Friend budget bot
│
├── includes/
│   ├── config.php            Constants, DB credentials, session, BASE_URL
│   ├── config.local.example.php
│   ├── db.php                PDO singleton
│   ├── functions.php         Helpers: escaping, URLs, CSRF, auth, uploads,
│   │                         cart, orders, WhatsApp links
│   ├── header.php            Shared storefront header + cart badge + splash
│   ├── footer.php            Shared footer + modals + Best Friend panel
│   ├── product-card.php      Product card partial with quick add
│   └── category-card.php     Category card partial
│
├── admin/
│   ├── index.php             Login
│   ├── logout.php
│   ├── dashboard.php         Stats + recent requests
│   ├── orders.php            Purchase requests (list, detail, status, notes)
│   ├── products.php          Product list
│   ├── product-edit.php      Add / edit product
│   ├── product-delete.php    POST-only delete handler
│   ├── categories.php        Category CRUD
│   ├── gallery.php           Gallery CRUD
│   ├── messages.php          Enquiry inbox
│   ├── settings.php          Site settings + password
│   └── includes/
│       ├── auth.php          Session guard
│       ├── header.php        Admin layout + new-request badge
│       └── footer.php
│
├── assets/
│   ├── css/
│   │   ├── style.css         Storefront design system + cart/bot/splash
│   │   └── admin.css         Admin design system
│   ├── js/
│   │   ├── main.js           Global interactions, cart, bot, splash
│   │   ├── shop.js           Catalogue search / filter / paging
│   │   └── admin.js          Admin interactions
│   ├── images/               Generated SVG artwork + og-cover.png
│   └── uploads/              User uploads (products, categories, gallery)
│
├── database/
│   ├── standard_fireworks.sql   Full schema + catalogue + orders
│   └── upgrade-orders.sql       Adds orders to an existing install
│
└── tools/
    ├── generate-art.mjs      Vector artwork generator
    └── generate-og.mjs       PNG social card generator
```

---

## 7. How the purchase flow works

```
Product / quick view / Best Friend
        │  Add to cart (AJAX → api/cart.php)
        ▼
Session cart  ──►  cart.php  ──►  checkout.php
                                    │  validate + create_order()
                                    ▼
                              orders + order_items
                                    │
                                    ▼
              order-success.php?ref=SF26-XXXXXX
                                    │
                                    ▼
             WhatsApp / phone confirmation (no online payment)
```

- Quantities are capped at **99** per line; the cart stores product IDs and quantities only, so prices always come from the database.
- The reference format is `SF` + year + a six-character code, e.g. `SF26-A1B2C3`.
- Order statuses: **new → confirmed → packed → delivered**, plus **cancelled**.
- Admin notes are internal and never shown to the customer.
- The WhatsApp message is generated by `order_whatsapp_link()` in `includes/functions.php`.

---

## 8. Using Best Friend

Open the **Best Friend** pill in the bottom-left corner of any page and try:

| Message | Result |
|---|---|
| `₹3,000 for kids` | Balanced kid-friendly basket within budget |
| `Show me gift boxes` | Gift-box recommendations at the current budget |
| `2k for a birthday` | Budget parsed as ₹2,000, birthday context |
| `Do you deliver?` | Delivery FAQ answer |
| `Is there online payment?` | Explains the request-and-confirm process |
| `Reset` | Clears the saved budget, occasion and collection |

Under the hood, `api/assistant.php`:

1. Verifies the CSRF token.
2. Keeps a small conversation state in `$_SESSION['buddy']` (budget, occasion, collection).
3. Parses numbers with `k` / `thousand` / `lakh` suffixes and the ₹ symbol.
4. Matches occasion and collection keywords.
5. Answers FAQs before trying to build a basket.
6. Selects products with `buddy_pool()` and assembles a varied basket with `buddy_build()`.
7. Returns JSON: reply text, product cards, quick chips and totals.

To change the tone of voice or add intents, edit the `buddy_faq()` rules and the greeting strings in `api/assistant.php`.

---

## 9. Responsive design (mobile + desktop)

The layout is built mobile-first with fluid type and these breakpoints:

| Width | Behaviour |
|---|---|
| ≥ 1081px | Full desktop navigation, 4-column product grid, side-by-side cart/checkout |
| ≤ 1080px | Navigation collapses to the drawer, 3-column grid |
| ≤ 900px | 2-column grids, cart/checkout stack, product layout stacks |
| ≤ 640px | Single-column grids, compact header, full-width buy buttons, stacked cart rows |
| ≤ 400px | Small-phone header (brand + cart + menu only), reduced type |

Touch and accessibility details:
- 48px minimum tap targets in the mobile drawer.
- The drawer sits outside `.site-header` so its backdrop filter cannot trap it.
- The cart link stays visible on small screens (it is not an `.icon-btn`).
- `prefers-reduced-motion` disables the splash, hero sparks and reveal animations.
- Cart, checkout and confirmation pages carry `noindex` meta tags.

---

## 10. Admin panel guide

### Purchase requests
- New requests appear with a **gold badge** in the sidebar and a dashboard card.
- Search by reference, customer name or phone; filter by status.
- The detail screen shows line items, totals, delivery details, customer notes and WhatsApp/call shortcuts.
- Update the status and add internal notes, then save.
- Deleting a request also removes its line items.

### Products
- **Add** a product with name, optional Tamil name, category, pack size, MRP, description, sort order and image.
- Leave the **slug** blank to generate one from the name; duplicates are handled automatically.
- Untick **Visible in catalogue** to hide an item without deleting it.
- Tick **Featured** to include it in the home page highlights.
- Images are optional. If none is uploaded, the category artwork is used automatically.
- Allowed uploads: JPG, PNG, WEBP, GIF up to **5 MB**, validated by MIME type and `getimagesize()`.

### Categories
- Edit names, slugs, descriptions, artwork and display order.
- A category that still contains products cannot be deleted — move or delete those products first.

### Gallery
- Upload an image with a title and filter tag.
- The eye button toggles visibility; the bin button deletes the image and its file.

### Messages
- Contact-form submissions appear here.
- Opening a message marks it read.
- Reply directly by email or WhatsApp.

### Site Settings
- Brand name, tagline, short about text and catalogue disclaimer.
- Homepage hero eyebrow, heading and subtitle.
- Phone, WhatsApp number, email, address, hours and Google Maps embed URL.
- Social links.
- Admin password change.

Contact details are placeholders (`+91 90000 00000`, `919000000000`, `enquiries@standardfireworks.example`). Replace them with the real dealer details before publishing.

---

## 11. Security

The codebase applies:

- **PDO prepared statements** for every query that includes user input.
- **`htmlspecialchars()`** output escaping through the `e()` helper.
- **CSRF tokens** on every state-changing form and JSON endpoint, verified server-side.
- **bcrypt** password hashing (`password_hash` / `password_verify`) and `session_regenerate_id(true)` on login.
- **Login throttling** — five failed attempts trigger a five-minute pause.
- **POST-only destructive actions** with confirmation prompts.
- **Upload validation** — extension allow-list, MIME sniffing, image decoding check, random filenames.
- **Server-side validation** on cart quantities, checkout fields and the assistant payload.
- **`.htaccess` hardening**:
  - Directory listing disabled.
  - Access denied to `includes/` and `database/`.
  - PHP execution disabled inside `assets/uploads/`.
  - Security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`).
- `APP_DEBUG` is **off** by default. Enable it temporarily in `includes/config.local.php` while troubleshooting.

For a live server, also:
1. Change the admin password.
2. Use a dedicated MySQL user with a strong password.
3. Serve the site over HTTPS and add HSTS in `.htaccess`.
4. Point `sitemap.xml` and canonical URLs at your real domain.
5. Keep `APP_DEBUG` off.

---

## 12. Customisation

### Colours and typography
Every colour is a CSS custom property at the top of `assets/css/style.css` and `assets/css/admin.css`:

```css
--bg-1: #080F25;
--bg-2: #101B38;
--gold: #FFD700;
--red:  #FF2525;
--orange: #FF8C00;
--white: #FFFFFF;
--border: #C0C0C0;
```

Change the tokens once and the whole site follows.

### Splash screen
The splash appears on the home page once per browser session. Edit the markup in `includes/header.php` (`.splash`) and the timing in the `@keyframes splashAway` rule plus the `buddy`/splash block in `assets/js/main.js`.

### Artwork
The SVG scenes are generated by `tools/generate-art.mjs`. Edit the palette or scene functions, then run:

```bat
node tools\generate-art.mjs
```

To use your own photography instead, upload images through the admin panel or replace the files in `assets/images/`.

### Logo
The wordmark lives in `includes/header.php` (header) and `includes/footer.php` (footer). Replace the inline SVG or swap in an `<img>`.

### Adding a category
Use **Admin → Categories**. Give it a name, description and optional artwork; products can then be assigned to it. Navigation, footer and Best Friend aliases update from the database.

---

## 13. Troubleshooting

| Problem | Fix |
|---|---|
| **Database connection failed** | Start MySQL in XAMPP, confirm the database name, and check `includes/config.php` or `includes/config.local.php`. |
| **404 on inner pages** | Enable `mod_rewrite` in Apache, or use the built-in PHP server. |
| **Styles or images missing** | Confirm you are loading the site through `http://localhost/...`, not `file://`. Check that `BASE_URL` resolves correctly. |
| **Admin login loops back** | Ensure cookies are enabled. Session path follows the sub-folder automatically. |
| **Upload fails** | Check `assets/uploads/` is writable. Confirm the file is under 5 MB and is a real JPG/PNG/WEBP/GIF. |
| **Tamil names look garbled** | Import with `--default-character-set=utf8mb4` (or select utf8mb4 in phpMyAdmin). Do not re-save the SQL file in a non-UTF-8 editor. |
| **Cart is empty after checkout** | The cart uses a session cookie; make sure the browser accepts cookies and the site is opened on one hostname. |
| **Best Friend says it cannot find items** | The budget is below the cheapest item or the collection is filtered out; try a higher budget or press *Start over*. |
| **Prices look wrong after import** | Re-import the SQL file with UTF-8; the seed data is the printed MRP. |
| **Fonts do not load** | Google Fonts requires internet access. The site falls back to system fonts offline. |

To see detailed errors, create `includes/config.local.php`:

```php
<?php
define('APP_DEBUG', true);
```

Remember to remove it before going live.

---

## 14. Content and legal notes

- Product names, pack sizes and prices were transcribed from the supplied 2026 printed price list. Prices are **indicative MRP** and may change; confirm with the dealer.
- A purchase request is **not a binding order**. Stock, final pricing, delivery charges and payment are confirmed by phone or WhatsApp.
- The site intentionally takes **no online payment** and stores no card data.
- Fireworks regulations vary by state and municipality. Keep the safety page accurate for your area and follow local licensing rules.
- The dealer details in the database are placeholders. Replace them before publishing.
- The artwork shipped with this project is original and generated locally in the brand palette.

---

## 15. Default credentials at a glance

```
Storefront : http://localhost/standard-fireworks/
Admin      : http://localhost/standard-fireworks/admin/
Username   : admin
Password   : Admin@2026
```

**Change the password after your first sign-in.**
