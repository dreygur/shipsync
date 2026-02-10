<script setup>
defineProps({
  size: { type: String, default: 'md' }, // 'sm', 'md', 'lg'
})

const sizes = {
  sm: 'ss-h-5 ss-w-5 ss-border-2',
  md: 'ss-h-8 ss-w-8 ss-border-2',
  lg: 'ss-h-12 ss-w-12 ss-border-[3px]',
}
</script>

<template>
  <div class="ss-flex ss-flex-col ss-items-center ss-justify-center ss-gap-3 ss-py-12">
    <div
      class="ss-animate-spin ss-rounded-full ss-border-gray-200 ss-border-t-brand-500"
      :class="sizes[size] || sizes.md"
    ></div>
    <span v-if="size !== 'sm'" class="ss-text-sm ss-text-gray-400">Loading...</span>
  </div>
</template>
