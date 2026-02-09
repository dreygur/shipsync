/**
 * Conditional logger that only outputs when WP_DEBUG is enabled.
 *
 * Reads the debug flag from window.shipsyncAdmin.debug which is set
 * by PHP via wp_localize_script when WP_DEBUG is true.
 */

function isDebug() {
  return !!(window.shipsyncAdmin && window.shipsyncAdmin.debug)
}

export function logError(msg, err) {
  if (isDebug()) {
    console.error(`[ShipSync] ${msg}`, err) // eslint-disable-line no-console
  }
}

export function logWarn(msg, ...args) {
  if (isDebug()) {
    console.warn(`[ShipSync] ${msg}`, ...args) // eslint-disable-line no-console
  }
}
