<script setup>
defineProps({
  label: { type: String, required: true },
  value: { type: [Number, String], required: true },
  color: { type: String, default: '#2271b1' },
})
</script>

<template>
  <div class="ss-bg-white ss-rounded-lg ss-border ss-border-gray-200 ss-p-4 ss-flex ss-flex-col ss-items-center ss-min-w-[120px]">
    <span
      class="ss-text-2xl ss-font-bold ss-mb-1"
      :style="{ color }"
    >{{ value }}</span>
    <span class="ss-text-xs ss-text-gray-500 ss-uppercase ss-tracking-wide">{{ label }}</span>
  </div>
</template>
