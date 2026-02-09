# Changelog

All notable changes to ShipSync will be documented in this file.

## [2.1.0] - 2026-02-09

### Added
- Modern Vue 3 admin SPA with Pinia state management and Tailwind CSS
- REST API controllers for orders, couriers, settings, webhooks, and tracking
- Frontend tracking widget rebuilt as a Vue 3 component
- Courier service selector at WooCommerce checkout
- Conditional debug logger (only logs when `WP_DEBUG` is enabled)
- ESLint configuration for Vue 3 code quality
- Envato-ready documentation package

### Changed
- Replaced jQuery admin UI with Vue 3 + Vite build pipeline
- Replaced all `admin-ajax.php` handlers with WP REST API endpoints
- Full WPCS compliance: all output escaped, all input sanitized with `wp_unslash()`
- HPOS-compatible uninstall routine using WooCommerce CRUD API
- Updated minimum requirements: WordPress 6.0+, WooCommerce 7.0+
- Version synced across `shipsync.php`, `readme.txt`, and `composer.json`

### Fixed
- Multiple unescaped output violations (`_e()` replaced with `esc_html_e()`)
- Missing `wp_unslash()` on all `$_POST`, `$_GET`, `$_SERVER` access
- Potential XSS via `v-html` in courier settings card
- Redundant constant definitions removed from bootstrap file
- PHP 8.x compatibility improvements

### Removed
- Dead `fetchOrders()` function (replaced by `fetchOrdersWithHeaders`)
- Legacy jQuery admin scripts (`admin-modern.js`, `admin-orders.js`, `admin.js`)
- Legacy admin CSS files
- `class-ajax.php` (replaced by REST API controllers)

## [2.0.0] - 2024-12-01

### Added
- Initial release
- Multi-courier support: Steadfast, Pathao, RedX
- Webhook integration with multiple authentication methods
- Order tracking and delivery status management
- Admin dashboard with responsive design
- Customer-facing tracking widget
- Bulk order operations
- Email notifications for status changes
