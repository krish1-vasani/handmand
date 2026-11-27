# Handmade Crafts Marketplace (PHP + MySQL, XAMPP)
## Setup
> **Important:** This corrected package uses PHP-compatible bcrypt hashes for all demo accounts, so `password123` works with the login page.
1. Install XAMPP; start **Apache** and **MySQL**.
2. Copy this folder to `C:\xampp\htdocs\handmade` (folder name must be `handmade`, or change `BASE` in `config.php`).
3. Open http://localhost/phpmyadmin → Import → choose `database.sql` (creates DB `handmade_crafts` with demo data).
4. Visit http://localhost/handmade/
5. DB credentials (default root / no password) are in `config.php`.
## Demo logins (password `password123`)
Admin: admin@handmade.test · Artisan: asha@handmade.test (Elite), meera@, dev@, nila@ (pending) · Customer: riya@handmade.test, karan@handmade.test
## Security
PDO prepared statements, bcrypt hashing, CSRF token on every POST, session regeneration, output escaping, role checks on every dashboard, ownership checks on artisan/customer actions.
## Technology stack (as per project report)
HTML5 (page structure) · CSS3 (`assets/style.css`, responsive grid/flex UI) · JavaScript (`assets/app.js`: form validation, confirmations, auto-filtering, password toggle, animations) · PHP (backend, sessions, RBAC) · MySQL (`database.sql`) · XAMPP local server · Full Stack Development.

## Product image upload
Artisans can upload a JPG, PNG, or WEBP product image (maximum 5 MB) from Artisan Dashboard > Products. Uploaded files are stored in `uploads/products/` and the product image path is saved in the `products.images` column. Existing image URLs are still supported.


## Payment credentials and security
The package intentionally contains no usable Razorpay secret. Configure `RAZORPAY_KEY_ID` and `RAZORPAY_KEY_SECRET` as PHP/Apache environment variables, or use your own test credentials locally. Never publish real keys. If credentials were shared publicly, rotate them in your provider dashboard.

## Razorpay payment setup (Test Mode)
1. Create/login to a Razorpay account and switch the dashboard to **Test Mode**.
2. Create Test API keys and copy the Key ID and Key Secret.
3. Open `config.php` and replace `rzp_test_REPLACE_ME` and `REPLACE_ME`.
4. Make sure PHP cURL is enabled in XAMPP (`extension=curl` in `php.ini`), then restart Apache.
5. Import the updated `database.sql` into phpMyAdmin.
6. Customer checkout now supports Razorpay Checkout for UPI/cards/netbanking/wallets and Cash on Delivery.

The integration creates a Razorpay Order on the server, verifies the returned signature server-side, confirms the payment with Razorpay, and only then creates the marketplace order/payment records. Test payments do not move real money. Razorpay's live pricing is separate from Test Mode; current pricing/eligibility should be checked on Razorpay's official pricing page.

### Razorpay Test Mode
Razorpay's Test Mode is a simulated payment environment; no real money is deducted when using test API keys. For UPI testing, Razorpay documents `success@razorpay` and `failure@razorpay` as test IDs. In Test Mode, cards use Razorpay's test-card flow. See the official Razorpay testing documentation before demo day.


## Demo product photography
The seeded demo products use real photographs from Unsplash rather than cartoon/emoji placeholders. An internet connection is required to load these remote demo photos. Artisans can also upload their own JPG, PNG, or WEBP product photos from the Artisan Dashboard; uploaded photos are stored locally in `uploads/products/`.


## Important: after re-importing database.sql
If you imported/reset the database while the website was open, your browser may still contain an old PHP session.
This fixed version validates the logged-in user against the current `users` table automatically.
If you still see an old session, open `http://localhost/handmade/logout.php` once and log in again.

Demo customer:
- Email: `riya@handmade.test`
- Password: `password123`


## Additional pages and UI updates
- `about.php`: separate marketplace story page.
- `contact.php`: validated contact form that saves enquiries to `contact_messages`; email notifications are not configured.
- `search.php`: dedicated product search with category and sorting controls.
- `assets/style.css`: responsive story, contact, search and accessible-focus layouts.
- `includes/header.php`: shared navigation includes Search, Our Story and Contact.

## Database safety
`database.sql` no longer starts by dropping the database. It is intended for fresh setup and contains demo seed data; do not re-import it over an existing database without backing up and reviewing the SQL first.


## Premium visual identity
The storefront uses the **Mitti & Made** visual identity for the Handmade Crafts Marketplace presentation: warm ivory, terracotta, artisan photography, editorial serif headings, responsive product cards, and a consistent shared header/footer. The existing PHP/MySQL application and database-driven product flow are preserved.

## Before presenting
- Run the site locally in XAMPP and test each customer, artisan, and admin flow.
- Import the schema only into a fresh database, or review it carefully before applying to existing data.
- Configure Razorpay test keys using environment variables; do not commit real credentials.
- Demo product photos hosted by Unsplash need an internet connection. Locally uploaded product images remain in `uploads/products/`.
- Do not claim live payment processing until credentials and signature verification have been tested in the configured environment.

## Marketplace shopping interface update
- Amazon-inspired product browsing layout adapted to the Mitti & Made handmade brand.
- Search by product name, description, material, and artisan business.
- Filters for category, price range, minimum rating, and artisan badge.
- Sort by newest, price low-to-high, price high-to-low, and rating.
- Product cards show available product review ratings/counts when reviews exist, maker details, price, and artisan badge.
- Responsive product grid and filter panel for desktop, tablet, and mobile.

For a real demonstration, import `database.sql` into MySQL, confirm the database credentials in `config.php`, and open the project through XAMPP at `/handmade/`. Product-specific ratings use the existing `reviews` table; where a product has no reviews, the artisan's average rating is displayed.


## Professional dashboards
- Admin workspace: marketplace KPI cards, recent orders, quick management links, and cleaner navigation.
- Artisan studio: business identity and verification badge, sales/order/review metrics, latest orders, inventory reminders, and quick links to products/profile/reviews.
- Existing PHP + MySQL routes and role checks are preserved.

## Profile photos, saved addresses and live order tracking
1. Open phpMyAdmin, select the `handmade_crafts` database, choose **Import**, and import `migration_live_features.sql`. This is an additive migration; it creates the new profile/address/tracking tables and does not drop existing tables or data.
2. Customer accounts can open **My Profile** to upload a JPG/PNG/WEBP photo (max 3 MB), update name/phone, save multiple delivery addresses, and optionally capture GPS coordinates.
3. During checkout, the customer can type a full delivery address and optionally click **Use my current location**. The browser must grant location permission. Coordinates are optional; a complete address is still required.
4. After placing an order, the customer opens **My Orders → Track order**. The page refreshes tracking information every 10 seconds and displays a map when coordinates are available.
5. An artisan can open **Share location** for an active order from the Artisan Dashboard and click **Start live sharing**. The browser must allow GPS access and the page must stay open. Click **Stop sharing** when finished.

### Live tracking limitations
This is a browser-based demonstration suitable for a local college project. It is not a background tracking system: if the artisan closes the page, loses signal, or denies location permission, live updates stop. For a real production marketplace, use a dedicated delivery-partner app, authenticated delivery-person accounts, secure real-time transport, explicit customer consent, and a commercial routing/ETA service. OpenStreetMap's public tile service has usage policies and is not a guaranteed production SLA. The line drawn on the customer map is a visual connection between the two coordinates, not a turn-by-turn road route or accurate ETA.


## Checkout troubleshooting (important)

### Current location
- Run the local site using `http://localhost/handmade/` (browser geolocation is allowed on localhost) or deploy on HTTPS. Do not open PHP pages as `file://` URLs.
- Allow Location permission for the site in the browser and turn on device GPS/location services.
- The button captures coordinates and attempts reverse-geocoding to suggest an address. Reverse-geocoding requires internet access; if it fails, type the full address manually. A map/GPS result may not include a house number or apartment, so verify it before ordering.

### Razorpay online payment
- Online payment cannot work until you create/use your own Razorpay account and configure valid **Test Mode** API keys. In `config.php`, replace `rzp_test_REPLACE_ME` with your Razorpay Test Key ID and `REPLACE_ME` with the matching Test Key Secret. Never share or publish the secret.
- Ensure PHP cURL is enabled in `php.ini` (uncomment `extension=curl`, restart Apache) and the computer has internet access. Allow `checkout.razorpay.com` in the browser.
- Until keys are configured, the checkout explicitly warns that online payment is not set up; use Cash on Delivery to test the order flow. Test keys simulate payments and do not charge real money.


## Delivery partner workflow
1. Run `migration_delivery_boy.sql` once on an existing database (skip this if you imported the updated `database.sql` into a fresh database).
2. Register a user as **Delivery Boy**.
3. Log in as Admin and open Admin Dashboard → Orders → Assign delivery partners (or open `assign_delivery.php`). Assign each order.
4. Delivery partners log in and open Delivery Dashboard. They can call the customer, update status, and share GPS from the order's live-location page.
5. Customers open Orders → Track Order to see the assigned partner's name/phone and live location while sharing is enabled. GPS sharing requires browser location permission and HTTPS (or localhost).

For an existing database, run `migration_delivery_boy.sql` only once. Do not run it again because standard MySQL `ALTER TABLE ADD COLUMN` fails if the column already exists.


## Updated handmade product photography
See `PRODUCT_IMAGE_UPDATE.md` for the supplied collage, bundled product photo assets, and the safe migration steps for an existing MySQL database. The homepage collage and nine individual crop images are stored locally under `assets/images/`.
