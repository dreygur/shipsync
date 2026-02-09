<script setup>
import { ref, onMounted } from 'vue'
import OrderItem from './components/OrderItem.vue'

const props = defineProps({
  title: { type: String, default: 'Recent Orders' },
  orders: { type: Array, default: () => [] },
  showStatus: { type: Boolean, default: true },
  showCourier: { type: Boolean, default: true },
  viewAllUrl: { type: String, default: '' },
  currencySymbol: { type: String, default: '$' },
})

const visibleIndexes = ref(new Set())

onMounted(() => {
  props.orders.forEach((_, i) => {
    requestAnimationFrame(() => {
      setTimeout(() => {
        visibleIndexes.value = new Set([...visibleIndexes.value, i])
      }, i * 80)
    })
  })
})
</script>

<template>
  <div class="shipsync-wrap">
    <div class="ss-bg-white ss-rounded-lg ss-shadow-sm ss-border ss-border-gray-200 ss-p-6">
      <h3 v-if="title" class="ss-text-lg ss-font-semibold ss-text-gray-900 ss-mb-4">{{ title }}</h3>

      <div v-if="orders.length" class="ss-space-y-3">
        <div
          v-for="(order, index) in orders"
          :key="order.order_number || index"
          class="ss-transition-all ss-duration-400 ss-ease-out"
          :class="visibleIndexes.has(index) ? 'ss-opacity-100 ss-translate-y-0' : 'ss-opacity-0 ss-translate-y-5'"
        >
          <OrderItem
            :order="order"
            :show-status="showStatus"
            :show-courier="showCourier"
            :currency-symbol="currencySymbol"
          />
        </div>
      </div>

      <div v-else class="ss-text-center ss-py-8">
        <p class="ss-text-sm ss-text-gray-500">No orders found.</p>
      </div>

      <div v-if="viewAllUrl && orders.length" class="ss-mt-4 ss-text-center">
        <a
          :href="viewAllUrl"
          class="ss-inline-block ss-text-sm ss-font-medium ss-text-blue-600 hover:ss-text-blue-800 ss-transition-colors"
        >View All Orders &rarr;</a>
      </div>
    </div>
  </div>
</template>
