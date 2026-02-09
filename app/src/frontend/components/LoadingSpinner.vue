<script setup>
defineProps({
  size: {
    type: String,
    default: 'md',
    validator: (v) => ['sm', 'md'].includes(v),
  },
})
</script>

<template>
  <span
    class="ss-inline-block ss-rounded-full ss-border-2 ss-border-current ss-border-t-transparent ss-animate-spin"
    :class="size === 'sm' ? 'ss-w-4 ss-h-4' : 'ss-w-5 ss-h-5'"
    role="status"
    aria-label="Loading"
  ></span>
</template>
