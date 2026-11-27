# Mitti & Made — Handmade Product Photo Update

This update uses the handmade-crafts collage supplied in the conversation. It is bundled into the project as a compressed local homepage collection image and nine separate WebP product photographs.

## What changed

- `assets/images/handmade-crafts-collection.webp` — the complete supplied 3×3 handmade craft collage used in the existing Home hero background.
- `assets/images/products/` — nine individual photos cropped from that collage: jute bag, rattan basket, carved wooden elephant, candle, Madhubani painting, brass diya, terracotta vase, oxidized-silver earrings, and carved wooden tray.
- Product cards, product details, and the Artisan Dashboard's current-image preview use the shared `product_image_src()` helper.
- The Admin Dashboard product catalogue now includes a small product-photo preview.
- Legacy duplicated seeded image references are resolved to the bundled product photos. Custom artisan uploads in `uploads/products/` and custom image URLs continue to be respected.
- The default `database.sql` uses the local image paths for the updated demo products.

## Apply to an existing XAMPP installation

1. Back up your current `handmade` project folder and export your `handmade_crafts` database from phpMyAdmin.
2. Extract this ZIP and copy the included `handmade` folder into `C:\xampp\htdocs\` (replace the project files; do not delete or recreate your existing database).
3. Open `http://localhost/handmade/` and hard-refresh with `Ctrl + F5`. The bundled collage and mapped product photos are used by the website code for the original demo product names.
4. To save the image paths into your existing database too, open phpMyAdmin → `handmade_crafts` → Import and import `migration_handmade_product_images.sql`. This migration updates only `products.images` for matching demo product names.

## Notes

- No products, customers, artisans, orders, reviews, or other database records are deleted.
- Newly uploaded artisan product photos remain in `uploads/products/` and keep taking priority over the demo-photo defaults.
- The full collage and all nine crop files are local assets; they do not require internet access. A few original product photos that already correctly matched their products remain as their existing Unsplash references.
- This project was syntax-checked with PHP. A live XAMPP/MySQL browser session was not available in this environment.
