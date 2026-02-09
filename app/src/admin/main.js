import { createApp } from 'vue'
import { createPinia } from 'pinia'
import apiFetch from '@wordpress/api-fetch'
import App from './App.vue'
import { router } from './router/index.js'
import '../styles/admin.css'

// Configure @wordpress/api-fetch with the REST nonce from WordPress
const { nonce, restUrl } = window.shipsyncAdmin || {}

if (nonce) {
  apiFetch.use(apiFetch.createNonceMiddleware(nonce))
}
if (restUrl) {
  apiFetch.use(apiFetch.createRootURLMiddleware(restUrl))
}

const app = createApp(App)
app.use(createPinia())
app.use(router)
app.mount('#shipsync-app')
