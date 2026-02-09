import { ref } from 'vue'
import { trackingApi } from '../api'

export function useTracking() {
  const query = ref('')
  const result = ref(null)
  const loading = ref(false)
  const error = ref(null)

  async function search() {
    const trimmed = query.value.trim()
    if (!trimmed) return

    loading.value = true
    error.value = null
    result.value = null

    try {
      result.value = await trackingApi.search(trimmed)
    } catch (err) {
      if (err.code === 'shipsync_rest_tracking_not_found') {
        error.value = err.message || 'No order found for this order number or tracking code.'
      } else if (err.code === 'shipsync_rest_rate_limit') {
        error.value = err.message || 'Too many requests. Please try again later.'
      } else {
        error.value = err.message || 'Something went wrong. Please try again.'
      }
    } finally {
      loading.value = false
    }
  }

  function reset() {
    query.value = ''
    result.value = null
    loading.value = false
    error.value = null
  }

  return { query, result, loading, error, search, reset }
}
