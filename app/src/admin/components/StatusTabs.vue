<script setup>
defineProps({
  tabs: {
    type: Array,
    required: true,
    // Each tab: { key: string, label: string, count?: number }
  },
  modelValue: { type: String, required: true },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="ss-flex ss-flex-wrap ss-gap-1 ss-border-b ss-border-gray-200 ss-mb-4">
    <button
      v-for="tab in tabs"
      :key="tab.key"
      class="ss-px-3 ss-py-1.5 ss-text-sm ss-font-medium ss-border-b-2 ss-cursor-pointer ss-bg-transparent"
      :class="modelValue === tab.key
        ? 'ss-border-blue-500 ss-text-blue-600'
        : 'ss-border-transparent ss-text-gray-500 hover:ss-text-gray-700 hover:ss-border-gray-300'"
      @click="emit('update:modelValue', tab.key)"
    >
      {{ tab.label }}
      <span
        v-if="tab.count !== undefined"
        class="ss-ml-1 ss-text-xs ss-px-1.5 ss-py-0.5 ss-rounded-full"
        :class="modelValue === tab.key ? 'ss-bg-blue-100 ss-text-blue-600' : 'ss-bg-gray-100 ss-text-gray-500'"
      >{{ tab.count }}</span>
    </button>
  </div>
</template>
