<script setup>
defineProps({
  label: { type: String, required: true },
  value: { type: [Number, String], required: true },
  icon: { type: [Object, Function], default: null },
  iconBgClass: { type: String, default: 'ss-bg-brand-100 ss-text-brand-600' },
})
</script>

<template>
  <div class="ss-card ss-p-4 ss-flex ss-items-center ss-gap-3 ss-min-w-[140px]">
    <div
      v-if="icon"
      class="ss-flex ss-items-center ss-justify-center ss-w-10 ss-h-10 ss-rounded-full ss-flex-shrink-0"
      :class="iconBgClass"
    >
      <component :is="icon" class="ss-w-5 ss-h-5" />
    </div>
    <div>
      <div class="ss-text-stat ss-text-gray-900">{{ value }}</div>
      <div class="ss-text-xs ss-text-gray-500 ss-uppercase ss-tracking-wide ss-mt-0.5">{{ label }}</div>
    </div>
  </div>
</template>
