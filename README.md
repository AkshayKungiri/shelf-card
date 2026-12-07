# Shelf Card

A WordPress plugin that renders a product card on the server. It is a sample of the work I do on client sites: a Gutenberg block, a WooCommerce integration that stays optional, an Elementor widget that uses the same markup, and CSS that loads only when the card is on the page.

## What it shows

- PHP plugin structure and a `block.json` block
- Editor UI in JavaScript, using the packages WordPress already ships (`wp.element`, `wp.blocks`, `wp.components`)
- Sass compiled to CSS with npm (`npm run build`)
- WooCommerce price, stock, image, and add-to-cart link when WooCommerce is active
- An Advanced Custom Fields text field on products when ACF is active
- An Elementor widget that prints the same card when Elementor is active
- A fixed 96 by 96 image box, so the card does not jump when the image arrives

The plugin still works with only WordPress. Without WooCommerce, the card is a heading and a summary.

## Install

1. Copy this folder to `wp-content/plugins/shelf-card`.
2. Activate **Shelf Card**.
3. Add the **Shelf Card** block, or the **Shelf Card** Elementor widget.

To rebuild the stylesheet after editing `src/style.scss`:

```bash
npm install
npm run build
```

The compiled file is `block/style.css`. The plugin uses that file, so a site does not need Node to run it.

## Performance

The block stylesheet is registered from `block.json`, so WordPress prints it on views that contain the block. The Elementor widget enqueues the same file only while that widget renders. There is no front-end JavaScript. Product images use `wp_get_attachment_image()`, which includes width and height.

## Debugging

If the product select in the editor is empty, WooCommerce is inactive or the current user cannot `edit_posts`. The route is `GET /wp-json/shelf-card/v1/products`. If the price is missing on the front end, confirm the product is published and that `wc_get_product()` returns it. ACF and Elementor are not required.
