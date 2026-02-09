import { defineStore } from 'pinia'
import { ref } from 'vue'
import { couriersApi } from '@/api/client'
import { logError } from '@/utils/logger'

export const useCouriersStore = defineStore('couriers', () => {
  const couriers = ref([])
  const courierDetails = ref({})
  const testResults = ref({})
  const balanceResults = ref({})
  const loading = ref(false)

  async function fetchCouriers() {
    loading.value = true
    try {
      const data = await couriersApi.list()
      couriers.value = data
    } catch (error) {
      logError('Failed to fetch couriers:', error)
    } finally {
      loading.value = false
    }
  }

  async function fetchCourierDetail(slug) {
    try {
      const data = await couriersApi.get(slug)
      courierDetails.value[slug] = data
      return data
    } catch (error) {
      logError('Failed to fetch courier detail:', error)
      throw error
    }
  }

  async function testConnection(slug) {
    testResults.value[slug] = { loading: true }
    try {
      const data = await couriersApi.test(slug)
      testResults.value[slug] = { loading: false, success: true, message: data.message || 'Connection successful' }
      return data
    } catch (error) {
      testResults.value[slug] = { loading: false, success: false, message: error.message || 'Connection failed' }
      throw error
    }
  }

  async function getBalance(slug) {
    balanceResults.value[slug] = { loading: true }
    try {
      const data = await couriersApi.balance(slug)
      balanceResults.value[slug] = { loading: false, ...data }
      return data
    } catch (error) {
      balanceResults.value[slug] = { loading: false, error: error.message || 'Failed to get balance' }
      throw error
    }
  }

  return {
    couriers,
    courierDetails,
    testResults,
    balanceResults,
    loading,
    fetchCouriers,
    fetchCourierDetail,
    testConnection,
    getBalance,
  }
})
