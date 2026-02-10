<script setup>
import { ref, watch } from 'vue'
import { MagnifyingGlassIcon, XMarkIcon } from '@heroicons/vue/20/solid'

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

function clear() {
  localValue.value = ''
  emit('update:modelValue', '')
}
</script>

<template>
  <div class="ss-relative">
    <MagnifyingGlassIcon class="ss-absolute ss-left-3 ss-top-1/2 ss--translate-y-1/2 ss-w-4 ss-h-4 ss-text-gray-400 ss-pointer-events-none" />
    <input
      type="text"
      :value="localValue"
      :placeholder="placeholder"
      class="ss-input ss-pl-9 ss-pr-8"
      @input="onInput"
    />
    <button
      v-if="localValue"
      class="ss-absolute ss-right-2 ss-top-1/2 ss--translate-y-1/2 ss-p-0.5 ss-rounded-full ss-text-gray-400 hover:ss-text-gray-600 hover:ss-bg-gray-100 ss-cursor-pointer ss-bg-transparent ss-border-0 ss-transition-colors"
      @click="clear"
    >
      <XMarkIcon class="ss-w-4 ss-h-4" />
    </button>
  </div>
</template>
