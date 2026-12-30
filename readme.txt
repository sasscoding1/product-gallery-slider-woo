=== Product Gallery Slider for WooCommerce ===
Contributors: sasscoding1
Tags: woocommerce, product gallery, slider, swiper, thumbnail slider
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Replace the default WooCommerce single-product gallery with a fast, responsive Swiper-powered slider.
Choose between a plain Normal Slider or a Thumbnail Slider positioned Left, Right, Top, or Bottom —
set globally or per product. Fully responsive on desktop, tablet and mobile.

== Description ==

**Product Gallery Slider for WooCommerce** gives every product page a modern, touch-friendly image
gallery built on Swiper.js.

Features:

* 5 layouts: Normal Slider, Thumbnail Slider (Left / Right / Top / Bottom)
* Works with any theme — only requires WooCommerce, no dependency on any specific page builder
* Global default layout, set from WooCommerce > Gallery Slider
* Per-product override from the Product Data panel (General tab)
* Separate layout choice for mobile devices
* Auto-insert toggle: let the plugin replace the default gallery automatically, or turn it off and place the gallery yourself anywhere using the `[pgs_product_gallery]` shortcode (works inside any page builder's shortcode/text widget)
* Optional autoplay, loop, image zoom
* Independent on/off toggles for main slider arrows, thumbnail arrows, and pagination dots
* Polished, modern circular navigation arrows on both the main image and the thumbnail strip (all four thumbnail positions)
* Adjustable thumbnail size, number of visible thumbnails, and slide gap
* Fully responsive — automatically switches to your chosen mobile layout under 767px
* Swiper.js library bundled locally (no external CDN requests)
* Lightweight — assets only load on single product pages (or wherever the shortcode is used)

== Shortcode ==

`[pgs_product_gallery]` — shows the gallery for the current product (use on a single product template).
`[pgs_product_gallery id="123"]` — shows the gallery for a specific product by ID, usable on any page.
`[pgs_product_gallery layout="thumb-left"]` — forces a layout for that instance, ignoring the global/per-product setting.

Place it via any page builder's Shortcode/Text/HTML widget, a Gutenberg Shortcode block, or directly in a template with `do_shortcode()`.

== Installation ==

1. Upload the `product-gallery-slider-woo` folder to `/wp-content/plugins/`.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **WooCommerce > Gallery Slider** to configure the default layout and options.
4. (Optional) Open any product, scroll to the "Gallery Slider Layout" field under the
   General tab of Product Data, and choose a layout that overrides the global default
   for that product only.

== Frequently Asked Questions ==

= Does this work with variable products / variation images? =
Yes, it uses the standard WooCommerce product gallery images and featured image.

= Can I use a different layout on mobile than desktop? =
Yes — set "Layout on Mobile" separately in WooCommerce > Gallery Slider settings.

== Changelog ==

= 1.0.0 =
* Initial release.
