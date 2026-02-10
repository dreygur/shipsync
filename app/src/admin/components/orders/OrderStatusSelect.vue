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
    class="ss-input ss-w-auto ss-py-1 ss-px-2 ss-text-xs ss-cursor-pointer"
    @change="emit('change', $event.target.value)"
  >
    <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
  </select>
</template>
