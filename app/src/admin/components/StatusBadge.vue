<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: { type: String, required: true },
  type: { type: String, default: 'order' }, // 'order' or 'courier'
})

const orderColors = {
  'pending': { bg: 'ss-bg-warning-100', text: 'ss-text-warning-700', dot: 'ss-bg-warning-500', label: 'Pending' },
  'processing': { bg: 'ss-bg-brand-100', text: 'ss-text-brand-700', dot: 'ss-bg-brand-500', label: 'Processing' },
  'on-hold': { bg: 'ss-bg-danger-100', text: 'ss-text-danger-700', dot: 'ss-bg-danger-500', label: 'On Hold' },
  'completed': { bg: 'ss-bg-success-100', text: 'ss-text-success-700', dot: 'ss-bg-success-500', label: 'Completed' },
  'cancelled': { bg: 'ss-bg-gray-100', text: 'ss-text-gray-600', dot: 'ss-bg-gray-400', label: 'Cancelled' },
  'refunded': { bg: 'ss-bg-gray-100', text: 'ss-text-gray-500', dot: 'ss-bg-gray-400', label: 'Refunded' },
  'failed': { bg: 'ss-bg-danger-100', text: 'ss-text-danger-700', dot: 'ss-bg-danger-500', label: 'Failed' },
  'out-shipping': { bg: 'ss-bg-brand-100', text: 'ss-text-brand-700', dot: 'ss-bg-brand-500', label: 'Out for Shipping' },
}

const courierColors = {
  'in_review': { bg: 'ss-bg-brand-100', text: 'ss-text-brand-700', dot: 'ss-bg-brand-500', label: 'In Review' },
  'pending': { bg: 'ss-bg-warning-100', text: 'ss-text-warning-700', dot: 'ss-bg-warning-500', label: 'Pending' },
  'hold': { bg: 'ss-bg-danger-100', text: 'ss-text-danger-700', dot: 'ss-bg-danger-500', label: 'On Hold' },
  'delivered': { bg: 'ss-bg-success-100', text: 'ss-text-success-700', dot: 'ss-bg-success-500', label: 'Delivered' },
  'delivered_approval_pending': { bg: 'ss-bg-brand-100', text: 'ss-text-brand-700', dot: 'ss-bg-brand-500', label: 'Delivered (Pending)' },
  'cancelled': { bg: 'ss-bg-gray-100', text: 'ss-text-gray-600', dot: 'ss-bg-gray-400', label: 'Cancelled' },
  'cancelled_approval_pending': { bg: 'ss-bg-gray-100', text: 'ss-text-gray-500', dot: 'ss-bg-gray-400', label: 'Cancelled (Pending)' },
  'partial_delivered': { bg: 'ss-bg-warning-100', text: 'ss-text-warning-700', dot: 'ss-bg-warning-500', label: 'Partially Delivered' },
  'partial_delivered_approval_pending': { bg: 'ss-bg-warning-100', text: 'ss-text-warning-700', dot: 'ss-bg-warning-500', label: 'Partial (Pending)' },
}

const defaultBadge = { bg: 'ss-bg-gray-100', text: 'ss-text-gray-600', dot: 'ss-bg-gray-400' }

const badge = computed(() => {
  const map = props.type === 'courier' ? courierColors : orderColors
  const found = map[props.status]
  if (found) return found
  return { ...defaultBadge, label: props.status.replace(/[_-]/g, ' ') }
})
</script>

<template>
  <span
    class="ss-inline-flex ss-items-center ss-gap-1.5 ss-px-2.5 ss-py-0.5 ss-rounded-badge ss-text-xs ss-font-medium ss-whitespace-nowrap ss-capitalize"
    :class="[badge.bg, badge.text]"
  >
    <span class="ss-w-1.5 ss-h-1.5 ss-rounded-full ss-flex-shrink-0" :class="badge.dot"></span>
    {{ badge.label }}
  </span>
</template>
