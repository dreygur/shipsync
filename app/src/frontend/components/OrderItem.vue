<script setup>
import StatusBadge from './StatusBadge.vue'

defineProps({
  order: { type: Object, required: true },
  showStatus: { type: Boolean, default: true },
  showCourier: { type: Boolean, default: true },
  currencySymbol: { type: String, default: '$' },
})
</script>

<template>
  <div class="ss-bg-white ss-border ss-border-gray-200 ss-rounded-lg ss-p-4 ss-card-hover">
    <div class="ss-flex ss-items-center ss-justify-between ss-mb-2">
      <span class="ss-text-sm ss-font-semibold ss-text-gray-900">#{{ order.order_number }}</span>
      <span class="ss-text-sm ss-font-medium ss-text-gray-700">
        {{ currencySymbol }}{{ parseFloat(order.total).toFixed(2) }}
      </span>
    </div>

    <div class="ss-space-y-1.5">
      <p v-if="order.customer_name" class="ss-text-sm ss-text-gray-600">{{ order.customer_name }}</p>

      <div class="ss-flex ss-flex-wrap ss-items-center ss-gap-2">
        <StatusBadge v-if="showStatus && order.status" :status="order.status" type="order" />
        <span
          v-if="showCourier && order.courier_name"
          class="ss-text-xs ss-text-gray-500"
        >{{ order.courier_name }}</span>
      </div>

      <p v-if="order.date" class="ss-text-xs ss-text-gray-400">{{ order.date }}</p>
    </div>
  </div>
</template>
