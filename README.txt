=== Uduny Integration ===
Contributors: unusualdope
Donate link: https://uduny.com
Tags: search, integration, woocommerce, export, json, uduny
Requires at least: 5.3
Tested up to: 7.1
Requires PHP: 7.0
Stable tag: 1.7.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Easily integrate Uduny in your website. Export posts, custom post types, WooCommerce products and taxonomies as JSON, and feed Uduny with search, add-to-cart and purchase events.

== Description ==

Uduny Integration connects your WordPress/WooCommerce site to the Uduny search and analytics platform.

It exposes a JSON export endpoint for every content group you define, so Uduny can index your content, and it reports commerce events back to Uduny so your search experience reflects real user behavior.

**Main features:**

* **JSON export endpoints** – Each export group gets its own public URL at `udsi-export/{slug}` returning a JSON payload that Uduny consumes.
* **Any post type or taxonomy** – Export posts, pages, custom post types, and taxonomies (terms), with configurable post status.
* **WooCommerce product data** – Prices, sale prices, stock quantity, stock status, categories, brands, tags, attributes and product variations are included for products.
* **Taxonomy filters** – Restrict each export group to specific taxonomy terms, and control product availability (only in stock, in stock plus backorder, or all products).
* **Pagination** – `offset`, `limit` and `request_total` query parameters let Uduny crawl large catalogs in batches.
* **Multilingual support** – Export a specific language when using WPML, Polylang or GTranslate, and GTranslate translation keys (`gt_translate_keys`) are injected into the payload.
* **Event tracking** – Links the Uduny search session to the WooCommerce session and reports `add_to_cart` and `purchase` events to Uduny's `/api/store-event-cms` endpoint.
* **Testing mode** – Preview the Uduny widget on your frontend before going live, by visiting `?udsi-enhance-search=testing` on your site.

== Installation ==

1. Upload the `ud-search-integration` folder to the `/wp-content/plugins/` directory, or install the plugin zip through *Plugins → Add New → Upload Plugin*.
1. Activate the plugin through the *Plugins* menu in WordPress. The required database tables (`udsi_groups`, `udsi_post_types`, `udsi_sessions`, `udsi_configs`) are created automatically.
1. Go to **Uduny Integration → Config** in the admin menu.
1. Paste the **Integration Link** provided by Uduny into the *Integration Link* field and save.
1. Define which content to export:
   * **Post Types** – Register the post types (and taxonomies) you want to make available for export.
   * **Export Group** – Create a group with a name, slug, post type, post status and taxonomy filters. Each group is then reachable at `https://your-site.com/udsi-export/{slug}`.
1. Give the endpoint URL(s) to Uduny, then switch **Production Mode** on when you are ready to go live.

== Frequently Asked Questions ==

= Where can I find my export endpoint? =

Every export group you create gets its own endpoint at `https://your-site.com/udsi-export/{group-slug}`. The slug is set when you create the group in *Uduny Integration → Export Group*.

= How do I test the integration before going live? =

Leave **Production Mode** off and click the *Testing mode* button on the Config page, or visit `https://your-site.com/?udsi-enhance-search=testing`. The Uduny script is only loaded for visitors when production mode is enabled (or in testing mode via that query parameter).

= Can I export WooCommerce products? =

Yes. Select `product` as the post type in your export group. The payload includes price, sale price, quantity, stock status, categories, brands, tags, attributes and variations. You can also restrict the export to in-stock products only.

= Does the plugin support multilingual sites? =

Yes. On each export group you can pick a translation type (WPML, Polylang or GTranslate) and a language. When GTranslate is selected and active, the export injects `gt_translate_keys` so GTranslate can translate the payload.

= What events are sent to Uduny? =

When a visitor reaches your site from Uduny search, their session is linked to the WooCommerce session. `add_to_cart` events are sent when items are added to the cart and `purchase` events are sent when an order is processed.

== Changelog ==

= 1.7.0 =
* Added taxonomy source support (export taxonomy terms instead of posts).
* Added GTranslate translation type with `gt_translate_keys` injection for items, variants, combinations and attributes.
* Added configurable image export size for exported items.
* Added product availability filters (in stock only, in stock plus backorder, all products).
* Added `request_total` query parameter support.
* Added Post Types management screen to register exportable post types and taxonomies.
* Improved WPML/Polylang language filtering and product variation export.