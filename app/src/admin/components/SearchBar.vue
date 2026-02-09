<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  placeholder: { type: String, default: 'Search...' },
})

const emit = defineEmits(['update:modelValue'])

const localValue = ref(props.modelValue)
let debounceTimer = null

watch(() => props.modelValue, (val) => {
  localValue.value = val
})

function onInput(e) {
  localValue.value = e.target.value
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    emit('update:modelValue', localValue.value)
  }, 300)
}
</script>

<template>
  <div class="ss-relative">
    <input
      type="text"
      :value="localValue"
      :placeholder="placeholder"
      class="ss-w-full ss-pl-9 ss-pr-3 ss-py-2 ss-border ss-border-gray-300 ss-rounded ss-text-sm ss-bg-white focus:ss-outline-none focus:ss-ring-1 focus:ss-ring-blue-500 focus:ss-border-blue-500"
      @input="onInput"
    />
    <svg class="ss-absolute ss-left-2.5 ss-top-2.5 ss-w-4 ss-h-4 ss-text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
  </div>
</template>
