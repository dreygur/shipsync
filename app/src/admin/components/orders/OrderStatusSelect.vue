<script setup>
defineProps({
  status: { type: String, required: true },
})

const emit = defineEmits(['change'])

const statuses = [
  { value: 'pending', label: 'Pending' },
  { value: 'processing', label: 'Processing' },
  { value: 'on-hold', label: 'On Hold' },
  { value: 'out-shipping', label: 'Out for Shipping' },
  { value: 'completed', label: 'Completed' },
  { value: 'cancelled', label: 'Cancelled' },
]
</script>

<template>
  <select
    :value="status"
    class="ss-text-xs ss-border ss-border-gray-300 ss-rounded ss-px-1.5 ss-py-1 ss-bg-white ss-cursor-pointer focus:ss-outline-none focus:ss-ring-1 focus:ss-ring-blue-500"
    @change="emit('change', $event.target.value)"
  >
    <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
  </select>
</template>
