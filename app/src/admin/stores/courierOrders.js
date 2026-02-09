import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { logError } from '@/utils/logger'

export const useCourierOrdersStore = defineStore('courierOrders', () => {
  const orders = ref([])
  const stats = ref({ total: 0, in_review: 0, pending: 0, hold: 0, delivered: 0, cancelled: 0 })
  const loading = ref(false)
  const currentPage = ref(1)
  const perPage = ref(10)
  const totalItems = ref(0)
  const totalPages = ref(0)
  const statusFilter = ref('all')
  const searchQuery = ref('')

  const queryParams = computed(() => {
    const params = {
      page: currentPage.value,
      per_page: perPage.value,
    }
    if (statusFilter.value !== 'all') {
      params.status = statusFilter.value
    }
    if (searchQuery.value) {
      params.search = searchQuery.value
    }
    return params
  })

  async function fetchOrders() {
    loading.value = true
    try {
      const response = await fetch(
        `${window.shipsyncAdmin.restUrl}shipsync/v1/courier-orders?${new URLSearchParams(queryParams.value)}`,
        {
          headers: {
            'X-WP-Nonce': window.shipsyncAdmin.nonce,
          },
        }
      )
      const data = await response.json()
      orders.value = data
      totalItems.value = parseInt(response.headers.get('X-WP-Total') || '0', 10)
      totalPages.value = parseInt(response.headers.get('X-WP-TotalPages') || '0', 10)
    } catch (error) {
      logError('Failed to fetch courier orders:', error)
    } finally {
      loading.value = false
    }
  }

  async function fetchStats() {
    try {
      const response = await fetch(
        `${window.shipsyncAdmin.restUrl}shipsync/v1/courier-orders/stats`,
        {
          headers: {
            'X-WP-Nonce': window.shipsyncAdmin.nonce,
          },
        }
      )
      stats.value = await response.json()
    } catch (error) {
      logError('Failed to fetch courier orders stats:', error)
    }
  }

  function setFilter(status) {
    statusFilter.value = status
    currentPage.value = 1
  }

  function setSearch(query) {
    searchQuery.value = query
    currentPage.value = 1
  }

  function setPage(page) {
    currentPage.value = page
  }

  function setPerPage(value) {
    perPage.value = value
    currentPage.value = 1
  }

  return {
    orders,
    stats,
    loading,
    currentPage,
    perPage,
    totalItems,
    totalPages,
    statusFilter,
    searchQuery,
    fetchOrders,
    fetchStats,
    setFilter,
    setSearch,
    setPage,
    setPerPage,
  }
})
