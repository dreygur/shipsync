# CLAUDE.md — ShipSync Development Rules

## Project Overview

**ShipSync** is a WooCommerce plugin for Bangladesh courier integration (Steadfast, Pathao, RedX).
Target: **Envato CodeCanyon marketplace** — premium WordPress plugin.

- **PHP**: 7.4+ minimum, 8.0+ recommended
- **WordPress**: 6.0+ required, tested up to 6.7
- **WooCommerce**: 7.0+ required (HPOS-compatible)
- **Frontend**: Vue 3 (Composition API) + Vite build system
- **License**: Regular/Extended Envato license (NOT GPL for Envato submission)

---

## Architecture

### Directory Structure (Target)

```
shipsync/
├── app/                          # Vue 3 source (NOT shipped to production)
│   ├── src/
│   │   ├── admin/                # Admin SPA
│   │   │   ├── components/       # Reusable Vue components
│   │   │   ├── composables/      # Vue composables (useOrders, useCouriers, etc.)
│   │   │   ├── pages/            # Page-level components (Orders, Settings, etc.)
│   │   │   ├── stores/           # Pinia stores
│   │   │   ├── api/              # REST API client functions
│   │   │   ├── router/           # Vue Router config
│   │   │   ├── utils/            # JS utilities
│   │   │   ├── App.vue
│   │   │   └── main.js
│   │   └── frontend/             # Frontend tracking widget
│   │       ├── components/
│   │       ├── TrackingApp.vue
│   │       └── main.js
│   ├── package.json
│   ├── vite.config.js
│   ├── tailwind.config.js        # Tailwind with prefix to avoid conflicts
│   └── postcss.config.js
├── assets/                       # Built assets (git-tracked, production-ready)
│   ├── dist/
│   │   ├── admin.js
│   │   ├── admin.css
│   │   ├── frontend.js
│   │   └── frontend.css
│   └── images/
├── includes/                     # PHP classes
│   ├── Admin/
│   │   ├── class-admin.php
│   │   ├── class-menu.php
│   │   └── class-meta-boxes.php
│   ├── API/                      # WP REST API controllers
│   │   ├── class-orders-controller.php
│   │   ├── class-couriers-controller.php
│   │   ├── class-settings-controller.php
│   │   └── class-webhook-controller.php
│   ├── Couriers/
│   │   ├── class-abstract-courier.php
│   │   ├── class-steadfast-courier.php
│   │   ├── class-pathao-courier.php
│   │   └── class-redx-courier.php
│   ├── Core/
│   │   ├── class-activator.php
│   │   ├── class-deactivator.php
│   │   ├── class-i18n.php
│   │   └── class-loader.php
│   ├── Database/
│   │   └── class-database.php
│   ├── Frontend/
│   │   ├── class-frontend.php
│   │   └── class-shortcodes.php
│   ├── Services/
│   │   ├── class-order-service.php
│   │   └── class-courier-service.php
│   └── Traits/
│       └── trait-singleton.php
├── languages/
├── templates/                    # PHP templates (fallback/email only)
├── vendor/                       # Composer deps (if any)
├── shipsync.php                  # Main plugin bootstrap
├── uninstall.php
├── composer.json
└── readme.txt                    # WordPress.org/Envato readme
```

### PHP Architecture Rules

1. **Namespace everything**: `namespace ShipSync\Admin;`, `namespace ShipSync\API;`, etc.
2. **PSR-4 autoloading** via Composer: `"ShipSync\\": "includes/"`
3. **No global functions** — all logic in classes. Never define a function inside a class method (`function foo() {}` inside a method body is a global function and violates this rule).
4. **Service container pattern** — central plugin class manages dependencies
5. **Repository pattern** for data access, **Service pattern** for business logic
6. **Singleton only for the main plugin class** — avoid singletons elsewhere; use dependency injection
7. **WordPress hooks** registered in a central Loader class, not scattered across constructors
8. **No sample/seed data in production code paths** — `create_tables()` must not insert sample rows; seeders belong in `seed.php` (dev-only, excluded from plugin zip)

### Frontend Architecture Rules

1. **Vue 3 Composition API** — no Options API, no mixins
2. **Pinia** for state management (NOT Vuex)
3. **Vue Router** for admin SPA navigation (hash mode: `#/orders`, `#/settings`)
4. **Vite** as the build tool with `@vitejs/plugin-vue`
5. **Tailwind CSS** with a prefix (`ss-`) to avoid WordPress conflicts
6. **All API calls go through WP REST API** — no admin-ajax.php for new code
7. **TypeScript optional** but all `.vue` files must use `<script setup>`
8. **Components use PascalCase** filenames: `OrderTable.vue`, `CourierCard.vue`

---

## WordPress Coding Standards (STRICT)

### PHP Standards

```php
// WordPress uses tabs for indentation, NOT spaces
// Opening brace on same line for functions/classes
// Space inside parentheses for control structures

// CORRECT:
if ( $condition ) {
    do_something();
}

function shipsync_get_orders( $args = array() ) {
    // ...
}

class ShipSync_Admin {
    public function __construct() {
        // ...
    }
}

// WRONG:
if($condition){
    do_something();
}
```

### Escaping Rules (MANDATORY — Envato reviewers will reject without these)

```php
// ALL output MUST be escaped. No exceptions.
esc_html( $text );           // Plain text
esc_attr( $attribute );      // HTML attributes
esc_url( $url );             // URLs
esc_js( $js_string );        // Inline JS
wp_kses_post( $html );       // HTML with allowed tags
wp_kses( $html, $allowed );  // HTML with custom allowed tags

// Translatable strings with escaping:
esc_html__( 'Text', 'shipsync' );
esc_html_e( 'Text', 'shipsync' );
esc_attr__( 'Text', 'shipsync' );

// printf patterns:
printf( esc_html__( 'Hello %s', 'shipsync' ), esc_html( $name ) );

// NEVER echo unescaped:
// WRONG: echo $variable;
// WRONG: <?= $variable ?>
// RIGHT: echo esc_html( $variable );
```

### Input Sanitization (MANDATORY)

```php
// ALL input MUST be sanitized before use
sanitize_text_field( $_POST['field'] );
absint( $_GET['id'] );
sanitize_email( $_POST['email'] );
sanitize_textarea_field( $_POST['notes'] );
wp_unslash() before sanitizing $_POST/$_GET/$_REQUEST

// Nonce verification on EVERY form/AJAX handler:
if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'shipsync_action' ) ) {
    wp_die( esc_html__( 'Security check failed.', 'shipsync' ) );
}

// Capability checks:
if ( ! current_user_can( 'manage_woocommerce' ) ) {
    wp_die( esc_html__( 'Unauthorized.', 'shipsync' ) );
}

// Enum/allowlist validation — ALWAYS restrict string inputs to known values:
$allowed_statuses = array( 'active', 'inactive' );
if ( ! in_array( $status, $allowed_statuses, true ) ) {
    return new WP_Error( 'invalid_status', esc_html__( 'Invalid status.', 'shipsync' ), array( 'status' => 400 ) );
}

// WooCommerce hook handlers that receive $_POST still need nonce checks —
// even if WC verifies its own nonce upstream, add an explicit guard:
if ( ! isset( $_POST['woocommerce-process-checkout-nonce'] )
    || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce-process-checkout-nonce'] ) ), 'woocommerce-process_checkout' )
) {
    return;
}
```

### Database Queries

```php
// ALWAYS use $wpdb->prepare() for queries with variables — including table-name-only queries.
// Use esc_sql() only on table names built from $wpdb->prefix (never user input):
$wpdb->prepare( "SELECT * FROM {$wpdb->prefix}shipsync_table WHERE id = %d", $id );

// SHOW TABLES pattern — table name from $wpdb->prefix is safe with esc_sql:
$wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->prefix . 'shipsync_logs' ) );

// IN (...) with dynamic IDs — always cast to int before implode, no prepare() needed for int lists:
$ids = implode( ',', array_map( 'intval', $courier_ids ) );
$wpdb->query( $wpdb->prepare( "UPDATE {$table} SET status = %s WHERE id IN ({$ids})", $status ) );

// Use WooCommerce CRUD API for order data, NOT direct DB queries
$order = wc_get_order( $order_id );
$order->get_meta( '_shipsync_courier_id' );
$order->update_meta_data( '_shipsync_tracking_code', $code );
$order->save();

// HPOS compatibility: NEVER query wp_posts/wp_postmeta for orders directly
```

### Naming Conventions

| Item | Convention | Example |
|------|-----------|---------|
| PHP Classes | `ShipSync_Class_Name` | `ShipSync_Order_Service` |
| PHP Methods | `snake_case` | `get_courier_orders()` |
| PHP Files | `class-{name}.php` | `class-order-service.php` |
| Hooks (actions) | `shipsync_{action}` | `shipsync_order_shipped` |
| Hooks (filters) | `shipsync_{filter}` | `shipsync_courier_list` |
| Options | `shipsync_{option}` | `shipsync_settings` |
| Meta keys | `_shipsync_{key}` | `_shipsync_tracking_code` |
| Transients | `shipsync_{name}` | `shipsync_courier_cache` |
| REST namespace | `shipsync/v1` | `/wp-json/shipsync/v1/orders` |
| Nonces | `shipsync_{action}_nonce` | `shipsync_save_settings_nonce` |
| JS globals | `shipsyncAdmin` / `shipsyncFrontend` | via `wp_localize_script` |

### Text Domain

- Text domain: `shipsync`
- ALL user-facing strings must use `__()`, `_e()`, `_n()`, `_x()`, `esc_html__()`, etc.
- Include translator comments for ambiguous strings: `/* translators: %s: courier name */`

---

## REST API Design

### Endpoints

```
GET    /wp-json/shipsync/v1/orders              # List orders (paginated)
GET    /wp-json/shipsync/v1/orders/{id}          # Single order
POST   /wp-json/shipsync/v1/orders/{id}/ship     # Send to courier
PATCH  /wp-json/shipsync/v1/orders/{id}/status    # Update order status

GET    /wp-json/shipsync/v1/couriers             # List configured couriers
GET    /wp-json/shipsync/v1/couriers/{slug}      # Courier details
POST   /wp-json/shipsync/v1/couriers/{slug}/test # Test courier connection

GET    /wp-json/shipsync/v1/settings             # Get settings
POST   /wp-json/shipsync/v1/settings             # Update settings

POST   /wp-json/shipsync/v1/webhook/{courier}    # Courier webhook (public)

GET    /wp-json/shipsync/v1/tracking/{code}      # Public tracking (no auth)
```

### REST Controller Pattern

```php
class ShipSync_Orders_Controller extends WP_REST_Controller {
    protected $namespace = 'shipsync/v1';
    protected $rest_base = 'orders';

    public function register_routes() { ... }
    public function get_items( $request ) { ... }
    public function get_item( $request ) { ... }
    public function get_items_permissions_check( $request ) {
        return current_user_can( 'manage_woocommerce' );
    }
}
```

### Webhook Security

Webhook endpoints are public by design (couriers call them), but must be hardened:

1. **Auth must be opt-out, not opt-in** — when `auth_enabled` is `true`, a token MUST be set; missing token must be rejected, not allowed through.
2. **Never return `true` for an unconfigured state** — ambiguous "backward compat" bypasses are a security hole.
3. **`auth_method` allowlist must be identical** in both the settings controller and the verification function — define the list once as a constant or shared method.
4. **Use `hash_equals()` for token comparison** — already done; never use `===` or `==` for secret comparison.
5. **Log rejections** — log failed webhook auth attempts to `error_log` for operator visibility.

```php
// CORRECT webhook auth guard:
public function verify_webhook_authentication( $request ) {
    $auth_enabled = get_option( 'shipsync_webhook_auth_enabled', false );
    $token        = get_option( 'shipsync_webhook_auth_token', '' );

    // Auth on but no token configured — fail closed, do not allow through.
    if ( $auth_enabled && empty( $token ) ) {
        return new WP_Error( 'rest_forbidden', esc_html__( 'Webhook not configured.', 'shipsync' ), array( 'status' => 503 ) );
    }

    // Auth disabled — open endpoint (operator's explicit choice).
    if ( ! $auth_enabled ) {
        return true;
    }

    // Verify supplied token against stored token.
    $supplied = $request->get_header( 'X-Webhook-Token' ) ?? '';
    if ( ! hash_equals( $token, $supplied ) ) {
        return new WP_Error( 'rest_forbidden', esc_html__( 'Invalid webhook token.', 'shipsync' ), array( 'status' => 401 ) );
    }

    return true;
}
```

### JSON Responses

**Never use `echo json_encode()`**. Always use WP functions — they set correct headers, handle encoding errors, and call `exit` safely:

```php
// REST controller callbacks: return, don't echo
return rest_ensure_response( $data );

// Non-REST AJAX handlers:
wp_send_json_success( $data );
wp_send_json_error( $message, $status_code );

// Custom response with status code:
wp_send_json( $data, $status_code );
```

### Error Handling

Never expose exception messages to the browser — they leak file paths, table names, and config detail:

```php
// WRONG:
wp_die( esc_html__( 'Activation failed: ', 'shipsync' ) . esc_html( $e->getMessage() ) );

// RIGHT:
error_log( 'ShipSync: ' . $e->getMessage() );
wp_die( esc_html__( 'Plugin activation failed. Check your error log.', 'shipsync' ) );
```

### IP Address Trust

Only trust `REMOTE_ADDR` for rate limiting and logging. `HTTP_CLIENT_IP` and `HTTP_X_FORWARDED_FOR` are client-controlled and trivially spoofed. Do not use them unless the site is behind a known reverse proxy with an explicit IP whitelist.

---

## Vue 3 / Vite Rules

### Component Style

```vue
<!-- ALWAYS use <script setup> -->
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useOrdersStore } from '@/stores/orders'
import OrderRow from '@/components/OrderRow.vue'

const store = useOrdersStore()
const loading = ref(false)

const filteredOrders = computed(() => {
  return store.orders.filter(o => o.status !== 'trash')
})

onMounted(async () => {
  loading.value = true
  await store.fetchOrders()
  loading.value = false
})
</script>

<template>
  <div class="ss-orders-page">
    <OrderRow
      v-for="order in filteredOrders"
      :key="order.id"
      :order="order"
    />
  </div>
</template>
```

### API Client Pattern

```js
// app/src/admin/api/client.js
import apiFetch from '@wordpress/api-fetch'

// Use @wordpress/api-fetch — it handles nonces automatically
export const ordersApi = {
  list: (params) => apiFetch({ path: '/shipsync/v1/orders', ...params }),
  get: (id) => apiFetch({ path: `/shipsync/v1/orders/${id}` }),
  ship: (id, data) => apiFetch({
    path: `/shipsync/v1/orders/${id}/ship`,
    method: 'POST',
    data,
  }),
}
```

### Vite Config Essentials

```js
// Outputs to assets/dist/ for WordPress enqueuing
// Library mode — no HTML, just JS + CSS bundles
// External: vue (loaded from CDN or wp_enqueue_script)
// Multiple entry points: admin + frontend
```

### Tailwind CSS Rules

- **Prefix all classes**: `ss-` (e.g., `ss-bg-white`, `ss-flex`, `ss-p-4`)
- **Scope styles** under `.shipsync-wrap` to prevent conflicts with WordPress admin
- **Do NOT use `@apply` with WordPress default classes** — keep WP admin styles separate
- **Dark mode**: use `class` strategy, toggled by a `.ss-dark` parent class

---

## Envato Marketplace Requirements

### MUST-HAVE for Envato Approval

1. **No GPL-only libraries** — Envato requires split licensing compatibility
2. **Complete documentation** — inline + separate docs folder with HTML docs
3. **No remote calls to your own server** — no license checking, no analytics
4. **No external CDN dependencies** — all assets must be bundled locally
5. **No minified-only code** — source files must be included or build must be reproducible
6. **Proper enqueuing** — never hardcode `<script>` or `<link>` tags
7. **No PHP warnings/notices** on PHP 8.0+
8. **No JavaScript console errors**
9. **Prefix everything** — no generic function/class names that could conflict
10. **Include `readme.txt`** in WordPress.org format even for Envato

### Envato-Specific Files

- `documentation/` folder with HTML-based docs
- `licensing.txt` explaining Regular vs Extended license
- Changelog in readme.txt and a CHANGELOG.md
- Screenshot images for Envato listing

### Code Quality Checklist (Pre-Submission)

- [ ] All PHP output escaped (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`)
- [ ] All input sanitized (`sanitize_text_field`, `absint`, etc.)
- [ ] All enum/string inputs validated against explicit allowlists before DB write
- [ ] Nonce verification on all forms and AJAX — including WooCommerce hook handlers
- [ ] Capability checks on all admin actions
- [ ] No direct file operations (use WP Filesystem API)
- [ ] No `eval()`, `exec()`, `system()`, `passthru()`
- [ ] No `file_get_contents()` for remote URLs (use `wp_remote_get()`)
- [ ] No `echo json_encode()` — use `wp_send_json()` / `rest_ensure_response()`
- [ ] No exception messages exposed in `wp_die()` — log internally, show generic string
- [ ] No global functions defined inside class methods
- [ ] No sample/seed data inserted from `create_tables()` or any production path
- [ ] `seed.php` excluded from plugin zip (dev artifact)
- [ ] Webhook auth allowlists identical between settings controller and verification method
- [ ] No deprecated WordPress functions
- [ ] All strings translatable with correct text domain
- [ ] Proper `wp_enqueue_*` for all assets
- [ ] Works with WP_DEBUG enabled (no notices/warnings)
- [ ] HPOS compatible (no direct `wp_posts` queries for orders)
- [ ] Compatible with PHP 7.4, 8.0, 8.1, 8.2, 8.3

---

## Build & Development Workflow

### Commands

```bash
# Frontend development
cd app && npm install
npm run dev          # Vite dev server with HMR (proxied through WP)
npm run build        # Build to assets/dist/
npm run lint         # ESLint + Prettier

# PHP
composer install
composer run phpcs   # WordPress Coding Standards check
composer run phpcbf  # Auto-fix PHPCS issues
```

### Git Rules

- **Commit `assets/dist/`** — Envato reviewers need built files
- **Do NOT commit `node_modules/` or `app/node_modules/`**
- **Do NOT commit `.env` files**
- **Exclude `seed.php` from the Envato zip** — keep in repo for local dev but add to `.distignore`
- Branch naming: `feature/vue-admin`, `fix/order-status-bug`
- Conventional commits: `feat:`, `fix:`, `refactor:`, `docs:`, `chore:`

---

## Critical Do's and Don'ts

### DO

- Use WordPress functions over PHP native equivalents (`wp_remote_get` not `curl`)
- Use WooCommerce CRUD API for all order operations
- Escape late (escape at the point of output, not when storing)
- Sanitize early (sanitize at the point of input)
- Validate data types and boundaries
- Add `/* translators: */` comments for complex printf strings
- Use `wp_safe_redirect()` and `wp_redirect()` with `exit`
- Register all scripts/styles through `wp_enqueue_*`
- Use `wp_add_inline_script()` for dynamic data instead of inline `<script>`

### DON'T

- Don't use `extract()` — ever
- Don't use short PHP tags (`<?`, `<?=`) — use `<?php echo`
- Don't concatenate when you can use `printf` / `sprintf`
- Don't store serialized data in meta — use JSON or separate meta keys
- Don't use `$_SERVER['REQUEST_URI']` without `esc_url()`
- Don't hardcode table prefixes — use `$wpdb->prefix`
- Don't enqueue scripts/styles globally — only on pages that need them
- Don't add admin notices outside of `admin_notices` hook
- Don't use `die()` / `exit()` — use `wp_die()` for admin, `wp_send_json_error()` for AJAX
- Don't use `echo json_encode()` — use `wp_send_json()` or `rest_ensure_response()`
- Don't expose `$e->getMessage()` in `wp_die()` — log it, show generic string
- Don't define global functions inside class methods — use `private static` methods
- Don't call sample data inserts from `create_tables()` or any non-dev code path
- Don't trust `HTTP_X_FORWARDED_FOR` or `HTTP_CLIENT_IP` for security decisions
- Don't return `true` from auth functions when configuration is incomplete — fail closed
- Don't let allowlists drift between the code that saves a value and the code that validates it
- Don't modify core WooCommerce templates without using proper overrides
- Don't add credit for ai

---

## Migration Notes (Current → Refactored)

### What to Preserve

- All existing WooCommerce order meta keys (`_steadfast_*`, `_pathao_*`, `_redx_*`)
- Webhook endpoint URL compatibility (`/wp-json/ocm/v1/webhook/` as alias)
- Database table `wp_ocm_couriers` — add migration, don't rename
- All existing WordPress options — add migration to new format
- Backward compatibility with existing installations for at least one version

### What to Remove

- jQuery dependencies in admin (replace with Vue)
- Legacy `ocm_*` AJAX action names (deprecate, then remove in next major)
- Redundant legacy constant definitions in main plugin file
- Inline PHP-rendered admin HTML (move to Vue SPA)
- `admin-modern.js`, `admin-orders.js` — replaced by Vue components

### Migration Strategy

1. Phase 1: Set up Vite + Vue 3 build pipeline, REST API controllers
2. Phase 2: Rebuild admin pages as Vue SPA (Orders, Courier Orders, Settings)
3. Phase 3: Rebuild frontend tracking widget as Vue component
4. Phase 4: Remove old jQuery code, clean up PHP template rendering
5. Phase 5: Final WPCS compliance pass, Envato documentation
