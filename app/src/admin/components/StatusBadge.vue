<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: { type: String, required: true },
  type: { type: String, default: 'order' }, // 'order' or 'courier'
})

const orderColors = {
  'pending': { bg: '#fef3c7', text: '#92400e', label: 'Pending' },
  'processing': { bg: '#dbeafe', text: '#1e40af', label: 'Processing' },
  'on-hold': { bg: '#fee2e2', text: '#991b1b', label: 'On Hold' },
  'completed': { bg: '#dcfce7', text: '#166534', label: 'Completed' },
  'cancelled': { bg: '#f3f4f6', text: '#374151', label: 'Cancelled' },
  'refunded': { bg: '#f3f4f6', text: '#6b7280', label: 'Refunded' },
  'failed': { bg: '#fee2e2', text: '#991b1b', label: 'Failed' },
  'out-shipping': { bg: '#dbeafe', text: '#1e40af', label: 'Out for Shipping' },
}

const courierColors = {
  'in_review': { bg: '#dbeafe', text: '#1e40af', label: 'In Review' },
  'pending': { bg: '#fef3c7', text: '#92400e', label: 'Pending' },
  'hold': { bg: '#fee2e2', text: '#991b1b', label: 'On Hold' },
  'delivered': { bg: '#dcfce7', text: '#166534', label: 'Delivered' },
  'delivered_approval_pending': { bg: '#dbeafe', text: '#1e40af', label: 'Delivered (Pending)' },
  'cancelled': { bg: '#f3f4f6', text: '#374151', label: 'Cancelled' },
  'cancelled_approval_pending': { bg: '#f3f4f6', text: '#6b7280', label: 'Cancelled (Pending)' },
  'partial_delivered': { bg: '#fff7ed', text: '#9a3412', label: 'Partially Delivered' },
  'partial_delivered_approval_pending': { bg: '#fef3c7', text: '#92400e', label: 'Partial (Pending)' },
}

const badge = computed(() => {
  const map = props.type === 'courier' ? courierColors : orderColors
  return map[props.status] || { bg: '#f3f4f6', text: '#374151', label: props.status.replace(/[_-]/g, ' ') }
})
</script>

<template>
  <span
    class="ss-inline-block ss-px-2 ss-py-0.5 ss-rounded ss-text-xs ss-font-medium ss-whitespace-nowrap ss-capitalize"
    :style="{ backgroundColor: badge.bg, color: badge.text }"
  >{{ badge.label }}</span>
</template>
