# Tavola — Restaurant WordPress Theme

A custom WordPress theme built by converting a bespoke HTML/CSS/JS restaurant website into a fully dynamic WordPress installation with WooCommerce online ordering and CRM integration.

## Installation

1. Upload the `tavola` folder to `wp-content/themes/`.
2. Activate the theme in **Appearance > Themes**.
3. Install and activate WooCommerce for online ordering.
4. Configure the CRM webhook URL in **Settings > Tavola CRM**.

## Key Features

- Custom post types for menu items (with prices, allergens, and dietary flags) and reservations
- WooCommerce integration with themed product cards, cart, and checkout
- Webhook-based CRM integration with retry logic (Go High Level, HubSpot, Zapier)
- Stripe webhook handler for custom payment verification
- AJAX reservation form with confirmation emails
- Responsive dark theme with parallax hero, testimonials carousel, and filterable menu grid
