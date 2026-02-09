<script setup>
import StatusBadge from './StatusBadge.vue'

defineProps({
  result: { type: Object, required: true },
})
</script>

<template>
  <div class="ss-bg-gray-50 ss-border ss-border-gray-200 ss-rounded-lg ss-p-5 ss-mt-4">
    <h4 class="ss-text-sm ss-font-semibold ss-text-gray-900 ss-mb-4">Tracking Details</h4>

    <dl class="ss-grid ss-grid-cols-1 sm:ss-grid-cols-2 ss-gap-x-6 ss-gap-y-3">
      <div v-if="result.order_number">
        <dt class="ss-text-xs ss-font-medium ss-text-gray-500 ss-uppercase ss-tracking-wide">Order Number</dt>
        <dd class="ss-mt-0.5 ss-text-sm ss-text-gray-900 ss-font-medium">{{ result.order_number }}</dd>
      </div>

      <div v-if="result.status">
        <dt class="ss-text-xs ss-font-medium ss-text-gray-500 ss-uppercase ss-tracking-wide">Order Status</dt>
        <dd class="ss-mt-1">
          <StatusBadge :status="result.status" type="order" />
        </dd>
      </div>

      <div v-if="result.courier_service">
        <dt class="ss-text-xs ss-font-medium ss-text-gray-500 ss-uppercase ss-tracking-wide">Courier</dt>
        <dd class="ss-mt-0.5 ss-text-sm ss-text-gray-900 ss-capitalize">{{ result.courier_service }}</dd>
      </div>

      <div v-if="result.tracking_code">
        <dt class="ss-text-xs ss-font-medium ss-text-gray-500 ss-uppercase ss-tracking-wide">Tracking Code</dt>
        <dd class="ss-mt-0.5 ss-text-sm ss-text-gray-900 ss-font-mono">{{ result.tracking_code }}</dd>
      </div>

      <div v-if="result.delivery_status">
        <dt class="ss-text-xs ss-font-medium ss-text-gray-500 ss-uppercase ss-tracking-wide">Delivery Status</dt>
        <dd class="ss-mt-1">
          <StatusBadge :status="result.delivery_status" type="courier" />
        </dd>
      </div>
    </dl>
  </div>
</template>
