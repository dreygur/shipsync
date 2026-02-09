import { createApp } from 'vue'
import apiFetch from '@wordpress/api-fetch'
import TrackingWidget from './TrackingWidget.vue'
import OrderCardWidget from './OrderCardWidget.vue'
import '../styles/frontend.css'

// Configure @wordpress/api-fetch with the REST URL from PHP.
const config = window.shipsyncFrontendVue || {}
if (config.restUrl) {
  apiFetch.use(apiFetch.createRootURLMiddleware(config.restUrl))
}

// Mount tracking widgets.
document.querySelectorAll('.shipsync-tracking-widget').forEach((el) => {
  const app = createApp(TrackingWidget, {
    title: el.dataset.title || '',
    placeholder: el.dataset.placeholder || '',
    buttonText: el.dataset.buttonText || '',
  })
  app.mount(el)
})

// Mount order card widgets.
document.querySelectorAll('.shipsync-order-card-widget').forEach((el) => {
  let orders = []
  try {
    orders = JSON.parse(el.dataset.orders || '[]')
  } catch {
    // Invalid JSON — render empty.
  }

  const app = createApp(OrderCardWidget, {
    title: el.dataset.title || '',
    orders,
    showStatus: el.dataset.showStatus !== 'false',
    showCourier: el.dataset.showCourier !== 'false',
    viewAllUrl: el.dataset.viewAllUrl || '',
    currencySymbol: el.dataset.currencySymbol || '$',
  })
  app.mount(el)
})
