import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import apiFetch from '@wordpress/api-fetch'
import { addQueryArgs } from '@wordpress/url'
import { ordersApi } from '@/api/client'
import { logError } from '@/utils/logger'

export const useOrdersStore = defineStore('orders', () => {
  const orders = ref([])
  const stats = ref({ total: 0, pending: 0, processing: 0, delivered: 0, cancelled: 0 })
  const loading = ref(false)
  const currentPage = ref(1)
  const perPage = ref(20)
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
      const response = await apiFetch({
        path: addQueryArgs('/shipsync/v1/orders', queryParams.value),
        parse: false,
      })
      const data = await response.json()
      orders.value = Array.isArray(data) ? data.filter(Boolean) : []
      totalItems.value = parseInt(response.headers.get('X-WP-Total') || '0', 10)
      totalPages.value = parseInt(response.headers.get('X-WP-TotalPages') || '0', 10)
    } catch (error) {
      logError('Failed to fetch orders:', error)
    } finally {
      loading.value = false
    }
  }

  async function fetchStats() {
    try {
      const data = await ordersApi.stats()
      stats.value = data
    } catch (error) {
      logError('Failed to fetch order stats:', error)
    }
  }

  async function updateOrderStatus(id, status) {
    try {
      const result = await ordersApi.updateStatus(id, { status })
      return result
    } catch (error) {
      logError('Failed to update order status:', error)
      throw error
    }
  }

  async function shipOrder(id, courierId) {
    try {
      const result = await ordersApi.ship(id, { courier_id: courierId })
      return result
    } catch (error) {
      logError('Failed to ship order:', error)
      throw error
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
    updateOrderStatus,
    shipOrder,
    setFilter,
    setSearch,
    setPage,
    setPerPage,
  }
})
